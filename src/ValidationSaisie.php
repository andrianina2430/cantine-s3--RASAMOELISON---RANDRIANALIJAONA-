<?php

declare(strict_types=1);

namespace App;

use PDO;

final class ValidationSaisie
{
    public const COUVERTS_MAX_PAR_RESERVATION = 50;
    public const DUREE_MAX_JOURS = 5;

    public static function verifierR1(PDO $pdo, array $saisie): ?string
    {
        $longueur = mb_strlen(trim($saisie['client']), 'UTF-8');
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        $couverts = trim($saisie['couverts']);
        if (!ctype_digit($couverts) || strlen($couverts) > 3
            || (int) $couverts < 1 || (int) $couverts > self::COUVERTS_MAX_PAR_RESERVATION) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à '
                . self::COUVERTS_MAX_PAR_RESERVATION . '.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $saisie['menu']]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    public static function verifierR2(string $dateDebut, string $dateFin): ?string
    {
        $debut = Dates::lire(trim($dateDebut));
        $fin = Dates::lire(trim($dateFin));
        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent exister et être au format AAAA-MM-JJ.';
        }

        $ecart = Dates::ecart($debut, $fin);
        if ($ecart < 0) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }
        if ($ecart + 1 > self::DUREE_MAX_JOURS) {
            return 'R2 : la durée maximale est de ' . self::DUREE_MAX_JOURS . ' jours.';
        }

        return null;
    }
}

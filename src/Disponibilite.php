<?php

declare(strict_types=1);

namespace App;

use DateInterval;
use PDO;

final class Disponibilite
{
    public const DELAI_MIN_JOURS = 2;
    public const COUVERTS_MAX_PAR_JOUR = 120;

    public static function verifierR3(string $dateJour, string $dateDebut): ?string
    {
        $jour = Dates::lire(trim($dateJour));
        $debut = Dates::lire(trim($dateDebut));
        if ($jour === null || $debut === null) {
            return 'R3 : la date du jour est invalide (format AAAA-MM-JJ attendu).';
        }

        if (Dates::ecart($jour, $debut) < self::DELAI_MIN_JOURS) {
            return 'R3 : le premier jour doit tomber au moins ' . self::DELAI_MIN_JOURS
                . ' jours après la date du jour.';
        }

        return null;
    }
    public static function verifierR4(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $debut = Dates::lire(trim($dateDebut));
        $fin = Dates::lire(trim($dateFin));
        if ($debut === null || $fin === null) {
            return 'R4 : les dates doivent exister et être au format AAAA-MM-JJ.';
        }
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour"
        );

        for ($d = $debut; $d <= $fin; $d = $d->add(new DateInterval('P1D'))) {
            $stmt->execute([':jour' => $d->format('Y-m-d')]);
            $deja = (int) $stmt->fetchColumn();
            if ($deja + $couverts > self::COUVERTS_MAX_PAR_JOUR) {
                return 'R4 : plus assez de places le ' . $d->format('Y-m-d') . ' ('
                    . $deja . ' déjà réservés, ' . $couverts . ' demandés, maximum '
                    . self::COUVERTS_MAX_PAR_JOUR . ').';
            }
        }

        return null;
    }
}

<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Reservations
{
    public static function valider(PDO $pdo, array $saisie, string $dateJour): ?string
    {
        return ValidationSaisie::verifierR1($pdo, $saisie)
            ?? ValidationSaisie::verifierR2($saisie['date_debut'], $saisie['date_fin'])
            ?? Disponibilite::verifierR3($dateJour, $saisie['date_debut'])
            ?? Disponibilite::verifierR4($pdo, $saisie['date_debut'], $saisie['date_fin'], (int) trim($saisie['couverts']));
    }

    public static function enregistrer(PDO $pdo, array $saisie, string $dateJour): int
    {
        $debut = Dates::lire(trim($saisie['date_debut']));
        $fin = Dates::lire(trim($saisie['date_fin']));
        $jour = Dates::lire(trim($dateJour));
        $couverts = (int) trim($saisie['couverts']);

        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $saisie['menu']]);
        $prixCouvert = (int) $stmt->fetchColumn();

        $nbJours = Dates::ecart($debut, $fin) + 1;
        $ecart = Dates::ecart($jour, $debut);
        $montant = Prix::calculer($prixCouvert, $couverts, $nbJours, $ecart);

        $stmt = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :jour)"
        );
        $stmt->execute([
            ':client' => trim($saisie['client']),
            ':menu' => $saisie['menu'],
            ':couverts' => $couverts,
            ':debut' => $debut->format('Y-m-d'),
            ':fin' => $fin->format('Y-m-d'),
            ':montant' => $montant,
            ':jour' => $jour->format('Y-m-d'),
        ]);

        return $montant;
    }
}

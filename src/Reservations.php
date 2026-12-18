<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Reservations
{
    public static function valider(PDO $pdo, array $saisie, string $dateJour): ?string
    {
        return ValidationSaisie::verifierR1($pdo, $saisie)
            ?? ValidationSaisie::verifierR2($saisie['date_debut'], $saisie['date_fin']);
    }

    public static function enregistrer(PDO $pdo, array $saisie, string $dateJour): void
    {
        $stmt = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :debut, :fin, 0, 'confirmee', :jour)"
        );
        $stmt->execute([
            ':client' => trim($saisie['client']),
            ':menu' => $saisie['menu'],
            ':couverts' => (int) trim($saisie['couverts']),
            ':debut' => trim($saisie['date_debut']),
            ':fin' => trim($saisie['date_fin']),
            ':jour' => trim($dateJour),
        ]);
    }
}

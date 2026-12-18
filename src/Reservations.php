<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Reservations
{
    /**
     * Contrôle les règles dans l'ordre et retourne le premier message d'erreur, ou null.
     * Les règles R1 à R4 seront branchées ici (tâches T2 et T3).
     *
     * @param array{client:string,menu:string,couverts:string,date_debut:string,date_fin:string} $saisie
     */
    public static function valider(PDO $pdo, array $saisie, string $dateJour): ?string
    {
        return null;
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

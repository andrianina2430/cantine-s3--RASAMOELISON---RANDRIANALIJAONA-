<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Annulation
{
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        $jour = Dates::lire(trim($dateJour));
        if ($jour === null) {
            return ['ok' => false, 'message' => 'R8 : la date du jour est invalide (format AAAA-MM-JJ attendu).'];
        }

        $reservation = false;
        if (ctype_digit($id) && strlen($id) <= 15) {
            $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
            $stmt->execute([':id' => (int) $id]);
            $reservation = $stmt->fetch();
        }
        if ($reservation === false) {
            return ['ok' => false, 'message' => 'R8 : réservation n° ' . $id . ' inconnue.'];
        }
        if ($reservation['statut'] === 'annulee') {
            return ['ok' => false, 'message' => 'R8 : la réservation n° ' . $id . ' est déjà annulée.'];
        }

        $ecart = Dates::ecart($jour, Dates::lire($reservation['date_debut']));
        if ($ecart < 0) {
            return ['ok' => false, 'message' => 'R8 : la réservation n° ' . $id . ' a déjà commencé, annulation impossible.'];
        }

        $pourcentage = $ecart >= 7 ? 100 : ($ecart >= 3 ? 50 : 0);
        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :jour, remboursement = :remb
             WHERE id = :id"
        );
        $stmt->execute([
            ':jour' => $jour->format('Y-m-d'),
            ':remb' => $remboursement,
            ':id' => (int) $id,
        ]);

        return [
            'ok' => true,
            'message' => 'Réservation n° ' . $id . ' annulée. Remboursement : '
                . number_format($remboursement, 0, '', ' ') . ' Ar (' . $pourcentage . ' %).',
        ];
    }
}

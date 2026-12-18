<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Annulation
{
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        $jour = self::lireDate($dateJour);
        if ($jour === null) {
            return [false, 'R8 : la date du jour doit être au format AAAA-MM-JJ et exister.'];
        }

        $reservation = false;
        if (preg_match('/^[0-9]{1,9}$/', $id)) {
            $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
            $stmt->execute([':id' => (int) $id]);
            $reservation = $stmt->fetch();
        }
        if ($reservation === false) {
            return [false, 'R8 : cette réservation n\'existe pas.'];
        }

        if ($reservation['statut'] === 'annulee') {
            return [false, 'R8 : cette réservation est déjà annulée.'];
        }

        $debut = new DateTime($reservation['date_debut']);
        $ecart = (int) $jour->diff($debut)->format('%r%a');
        if ($ecart < 0) {
            return [false, 'R8 : cette réservation a déjà commencé, elle ne peut plus être annulée.'];
        }

        if ($ecart >= 7) {
            $pourcentage = 100;
        } elseif ($ecart >= 3) {
            $pourcentage = 50;
        } else {
            $pourcentage = 0;
        }

        $montant = (int) $reservation['montant'];
        $remboursement = intdiv($montant * $pourcentage, 100);

        $stmt = $pdo->prepare(
            "UPDATE reservations
                SET statut = 'annulee', date_annulation = :jour, remboursement = :remb
              WHERE id = :id"
        );
        $stmt->execute([
            ':jour' => $dateJour,
            ':remb' => $remboursement,
            ':id' => (int) $id,
        ]);

        return [true, sprintf(
            'Réservation n° %d annulée. Remboursement : %s Ar (%d %%).',
            (int) $id,
            number_format($remboursement, 0, ',', ' '),
            $pourcentage
        )];
    }

    private static function lireDate(string $texte): ?DateTime
    {
        $d = DateTime::createFromFormat('!Y-m-d', $texte);
        if ($d === false || $d->format('Y-m-d') !== $texte) {
            return null;
        }

        return $d;
    }
}
<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

final class Disponibilite
{
    public const MAX_COUVERTS = 120;

    public static function delaiRespecte(string $dateJour, string $dateDebut): bool
    {
        $minimum = (new DateTimeImmutable($dateJour))->modify('+2 days');
        return new DateTimeImmutable($dateDebut) >= $minimum;
    }

    
    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= ? AND date_fin >= ?"
        );
        $stmt->execute([$jour, $jour]);
        return (int) $stmt->fetchColumn();
    }

    public static function jourComplet(PDO $pdo, string $debut, string $fin, int $couverts): ?string
    {
        $jour = new DateTimeImmutable($debut);
        $dernier = new DateTimeImmutable($fin);

        while ($jour <= $dernier) {
            $date = $jour->format('Y-m-d');
            if (self::couvertsReserves($pdo, $date) + $couverts > self::MAX_COUVERTS) {
                return $date;
            }
            $jour = $jour->modify('+1 day');
        }
        return null;
    }
}
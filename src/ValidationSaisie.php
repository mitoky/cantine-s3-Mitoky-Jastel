<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class ValidationSaisie
{
    public static function verifierR1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        $nom = trim($client);
        if (!preg_match('/^.{1,40}$/su', $nom)) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        $couverts = trim($couverts);
        if (!preg_match('/^[0-9]{1,3}$/', $couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    public static function verifierR2(string $debut, string $fin): ?string
    {
        $d1 = self::lireDate($debut);
        $d2 = self::lireDate($fin);
        if ($d1 === null || $d2 === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        $jours = (int) $d1->diff($d2)->format('%a') + 1;
        if ($jours > 5) {
            return 'R2 : la réservation ne peut pas durer plus de 5 jours.';
        }

        return null;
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
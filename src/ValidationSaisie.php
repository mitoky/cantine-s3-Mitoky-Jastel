<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * Contrôles R1 et R2 (tâche T2).
 * Chaque méthode renvoie null si tout est correct, sinon le message de refus
 * (qui commence par le numéro de la règle).
 */
final class ValidationSaisie
{
    /** R1 : nom, couverts, menu. */
    public static function verifierR1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        // /u compte les lettres accentuées pour 1 caractère (sans dépendre de mbstring).
        $nom = trim($client);
        if (!preg_match('/^.{1,40}$/su', $nom)) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        // Seulement des chiffres : refuse « abc », « 12,5 », « -3 », « 1e1 ».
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

    /** R2 : dates valides, fin pas avant début, 5 jours au plus. */
    public static function verifierR2(string $debut, string $fin): ?string
    {
        $d1 = self::lireDate($debut);
        $d2 = self::lireDate($fin);
        if ($d1 === null || $d2 === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        // Les dates AAAA-MM-JJ se comparent comme du texte.
        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        $jours = (int) $d1->diff($d2)->format('%a') + 1;   // premier et dernier jour compris
        if ($jours > 5) {
            return 'R2 : la réservation ne peut pas durer plus de 5 jours.';
        }

        return null;
    }

    /** Renvoie la date si le texte est une vraie date AAAA-MM-JJ, sinon null. */
    private static function lireDate(string $texte): ?DateTime
    {
        $d = DateTime::createFromFormat('!Y-m-d', $texte);
        if ($d === false || $d->format('Y-m-d') !== $texte) {
            return null;   // format faux, ou date inexistante (2026-02-30 devient 2026-03-02)
        }

        return $d;
    }
}
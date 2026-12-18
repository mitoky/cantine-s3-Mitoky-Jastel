<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

final class Tarification
{
    
    public static function calculerMontant(
        int $prixCouvert,
        int $couverts,
        string $debut,
        string $fin,
        string $dateJour
    ): int {
        $d = new DateTimeImmutable($debut);
        $f = new DateTimeImmutable($fin);

        $nbJours = (int) $d->diff($f)->format('%a') + 1;
        $ecart = (int) (new DateTimeImmutable($dateJour))->diff($d)->format('%r%a');

        $repas = $couverts * $nbJours;
        $montant = $repas * $prixCouvert;

        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant, 10);     
        }
        if ($repas >= 100) {
            $montant -= intdiv($montant, 10);      
        }

        return intdiv($montant + 99, 100) * 100;   
    }
}
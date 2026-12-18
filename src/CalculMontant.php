<?php

declare (strict_types=1) ;

namespace App;

use DateTimeImmutable;
use InvalidArgumentException;

final class CalculMontant
{
    public static function calculerMontant (
        int $couvertsParJour,
        int $prixCouvert,
        string $dateJour,
        string $dateDebut,
        string $dateFin
    ): int {

        if ($couvertsParJour < 1 || $prixCouvert <= 0) {
            throw new InvalidArgumentException(
                'Les couverts et le prix doivent être positifs.'
            );
        }

        // Conversion des dates.
        $jour = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $dateJour
        );

        $debut = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $dateDebut
        );

        $fin = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $dateFin
        );

        // Vérification des dates.
        if (
            $jour === false
            || $debut === false
            || $fin === false
            || $jour->format('Y-m-d') !== $dateJour
            || $debut->format('Y-m-d') !== $dateDebut
            || $fin->format('Y-m-d') !== $dateFin
            || $fin < $debut
        ) {
            throw new InvalidArgumentException(
                'Les dates fournies sont invalides.'
            );
        }

        // Nombre de jours de réservation, dates incluses.
        $nombreJours = $debut->diff($fin)->days + 1;

        // Nombre total de repas.
        $repas = $couvertsParJour * $nombreJours;

        // R5 : calcul du prix de base.
        $montant = $repas * $prixCouvert;

        // Calcul de l'écart entre le jour de référence et le début.
        $difference = $jour->diff($debut);

        $ecart = $difference->invert === 1
            ? -$difference->days
            : $difference->days;

        // R5 : majoration express de 10 %.
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant, 10);
        }

        // R6 : remise de 10 % à partir de 100 repas.
        if ($repas >= 100) {
            $montant -= intdiv($montant, 10);
        }

        // R7 : arrondi à la centaine supérieure.
        return intdiv($montant + 99, 100) * 100;
    }
}

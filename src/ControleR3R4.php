<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

final class ControleR3R4
{
    private const DELAI_MINIMUM = 2;
    private const CAPACITE_MAX = 120;

    /**
     * R3 : Vérifier le délai minimum de préparation.
     */
    public static function verifierDelaiPreparation (
        string $dateJour ,
        string $dateDebut
    ): bool {

        $jourReference = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $dateJour
        );

        $premierJour = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $dateDebut
        );

        if (
            $jourReference === false
            || $premierJour === false
            || $jourReference->format('Y-m-d') !== $dateJour
            || $premierJour->format('Y-m-d') !== $dateDebut
        ) {
            return false;
        }

        $dateMinimum = $jourReference->modify(
            '+' . self::DELAI_MINIMUM . ' days'
        );

        return $premierJour >= $dateMinimum;
    }

    /**
     * R4 : Vérifier la disponibilité pour chaque jour.
     */
    public static function verifierDisponibilite (
        PDO $pdo ,
        string $dateDebut ,
        string $dateFin ,
        int $couvertsDemandes
    ): bool {

        $debut = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $dateDebut
        );

        $fin = DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $dateFin
        );

        if (
            $debut === false
            || $fin === false
            || $debut->format('Y-m-d') !== $dateDebut
            || $fin->format('Y-m-d') !== $dateFin
            || $debut > $fin
            || $couvertsDemandes < 1
        ) {
            return false;
        }

        $sql = "
            SELECT COALESCE(SUM(couverts), 0)
            FROM reservations
            WHERE statut = 'confirmee'
              AND date_debut <= :jour_fin
              AND date_fin >= :jour_debut
        ";

        $requete = $pdo->prepare($sql);

        for (
            $jour = $debut;
            $jour <= $fin;
            $jour = $jour->modify('+1 day')
        ) {

            $date = $jour->format('Y-m-d');

            $requete->execute([
                ':jour_fin' => $date,
                ':jour_debut' => $date
            ]);

            $couvertsExistants = (int) $requete->fetchColumn();

            if (
                $couvertsExistants + $couvertsDemandes
                > self::CAPACITE_MAX
            ) {
                return false;
            }
        }

        return true;
    }
}

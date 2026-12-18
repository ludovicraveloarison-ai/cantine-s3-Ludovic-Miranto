<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use DateTimeZone;
use PDO;


final class Disponibilite
{
    public const DELAI_MINIMUM_JOURS = 2;
    public const CAPACITE_MAX_PAR_JOUR = 120;

    
    public static function verifierDelai(string $dateDebut, string $dateJour): ?string
    {
        $jour = self::parserDate($dateJour);
        if ($jour === null) {
            return 'R3 : la date du jour doit être une date valide au format AAAA-MM-JJ.';
        }

        $debut = self::parserDate($dateDebut);
        if ($debut === null) {
            return 'R3 : la date de début doit être une date valide au format AAAA-MM-JJ.';
        }

        $ecart = (int) $jour->diff($debut)->format('%r%a');
        if ($ecart < self::DELAI_MINIMUM_JOURS) {
            return sprintf(
                'R3 : délai insuffisant, le premier jour doit être au moins %d jours après la date du jour.',
                self::DELAI_MINIMUM_JOURS
            );
        }

        return null;
    }

    
    public static function couvertsReservesPourJour(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    
    public static function verifierDisponibilite(
        PDO $pdo,
        string $dateDebut,
        string $dateFin,
        int $couverts
    ): ?string {
        $debut = self::parserDate($dateDebut);
        $fin = self::parserDate($dateFin);
        if ($debut === null || $fin === null || $fin < $debut) {
            return 'R4 : période invalide pour vérifier la disponibilité.';
        }

        for ($jour = $debut; $jour <= $fin; $jour = $jour->modify('+1 day')) {
            $jourStr = $jour->format('Y-m-d');
            $dejaReserves = self::couvertsReservesPourJour($pdo, $jourStr);

            if ($dejaReserves + $couverts > self::CAPACITE_MAX_PAR_JOUR) {
                return sprintf(
                    'R4 : capacité dépassée le %s (%d déjà réservés + %d demandés > %d couverts max).',
                    $jourStr,
                    $dejaReserves,
                    $couverts,
                    self::CAPACITE_MAX_PAR_JOUR
                );
            }
        }

        return null;
    }

    
    public static function verifierR3EtR4(
        PDO $pdo,
        string $dateDebut,
        string $dateFin,
        int $couverts,
        string $dateJour
    ): ?string {
        $erreurR3 = self::verifierDelai($dateDebut, $dateJour);
        if ($erreurR3 !== null) {
            return $erreurR3;
        }

        return self::verifierDisponibilite($pdo, $dateDebut, $dateFin, $couverts);
    }

    private static function parserDate(string $texte): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte, new DateTimeZone('UTC'));
        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }
}

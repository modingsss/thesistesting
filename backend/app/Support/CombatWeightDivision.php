<?php

namespace App\Support;

use App\Models\TrainingCenter;

class CombatWeightDivision
{
    /**
     * Resolve weight division metadata for a given sport and weight in kilograms.
     *
     * @return array{sport:string,sport_label:string,division_name:?string,division_code:?string}
     */
    public static function resolve(?float $weightKg, ?string $sport): array
    {
        $normalizedSport = self::normalizeSport($sport);

        if ($weightKg === null || $weightKg <= 0) {
            return [
                'sport' => $normalizedSport,
                'sport_label' => self::sportLabel($normalizedSport),
                'division_name' => null,
                'division_code' => null,
            ];
        }

        if ($normalizedSport === 'boxing') {
            return [
                'sport' => 'boxing',
                'sport_label' => self::sportLabel('boxing'),
                'division_name' => self::boxingDivisionName($weightKg),
                'division_code' => self::boxingDivisionCode($weightKg),
            ];
        }

        return [
            'sport' => $normalizedSport,
            'sport_label' => self::sportLabel($normalizedSport),
            'division_name' => 'Open Weight',
            'division_code' => 'open_weight',
        ];
    }

    public static function inferSportFromTrainingCenter(TrainingCenter $center): string
    {
        $haystacks = [];
        $haystacks[] = strtolower((string) ($center->center_name ?? ''));

        foreach ($center->offers()->get(['title', 'description']) as $offer) {
            $haystacks[] = strtolower((string) ($offer->title ?? ''));
            $haystacks[] = strtolower((string) ($offer->description ?? ''));
        }

        $blob = implode(' ', array_filter($haystacks));

        if (str_contains($blob, 'boxing')) {
            return 'boxing';
        }

        if (str_contains($blob, 'muay thai') || str_contains($blob, 'kickboxing')) {
            return 'muay_thai';
        }

        if (str_contains($blob, 'mma') || str_contains($blob, 'mixed martial arts')) {
            return 'mma';
        }

        return 'combat_sports';
    }

    public static function normalizeSport(?string $sport): string
    {
        $value = strtolower(trim((string) $sport));
        $value = preg_replace('/[^a-z0-9]+/', '_', $value) ?? $value;
        $value = trim($value, '_');

        return match ($value) {
            'box', 'boxing' => 'boxing',
            'muay_thai', 'kickboxing' => 'muay_thai',
            'mma', 'mixed_martial_arts' => 'mma',
            default => 'combat_sports',
        };
    }

    private static function sportLabel(string $sport): string
    {
        return match ($sport) {
            'boxing' => 'Boxing',
            'muay_thai' => 'Muay Thai / Kickboxing',
            'mma' => 'MMA',
            default => 'Combat Sports',
        };
    }

    private static function boxingDivisionName(float $kg): string
    {
        if ($kg <= 47.63) return 'Minimumweight';
        if ($kg <= 48.99) return 'Light Flyweight';
        if ($kg <= 50.80) return 'Flyweight';
        if ($kg <= 52.16) return 'Super Flyweight';
        if ($kg <= 53.52) return 'Bantamweight';
        if ($kg <= 55.34) return 'Super Bantamweight';
        if ($kg <= 57.15) return 'Featherweight';
        if ($kg <= 58.97) return 'Super Featherweight';
        if ($kg <= 61.23) return 'Lightweight';
        if ($kg <= 63.50) return 'Super Lightweight';
        if ($kg <= 66.68) return 'Welterweight';
        if ($kg <= 69.85) return 'Super Welterweight';
        if ($kg <= 72.57) return 'Middleweight';
        if ($kg <= 76.20) return 'Super Middleweight';
        if ($kg <= 79.38) return 'Light Heavyweight';
        if ($kg <= 90.72) return 'Cruiserweight';

        return 'Heavyweight';
    }

    private static function boxingDivisionCode(float $kg): string
    {
        if ($kg <= 47.63) return 'minimumweight';
        if ($kg <= 48.99) return 'light_flyweight';
        if ($kg <= 50.80) return 'flyweight';
        if ($kg <= 52.16) return 'super_flyweight';
        if ($kg <= 53.52) return 'bantamweight';
        if ($kg <= 55.34) return 'super_bantamweight';
        if ($kg <= 57.15) return 'featherweight';
        if ($kg <= 58.97) return 'super_featherweight';
        if ($kg <= 61.23) return 'lightweight';
        if ($kg <= 63.50) return 'super_lightweight';
        if ($kg <= 66.68) return 'welterweight';
        if ($kg <= 69.85) return 'super_welterweight';
        if ($kg <= 72.57) return 'middleweight';
        if ($kg <= 76.20) return 'super_middleweight';
        if ($kg <= 79.38) return 'light_heavyweight';
        if ($kg <= 90.72) return 'cruiserweight';

        return 'heavyweight';
    }
}

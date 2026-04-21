<?php

namespace Database\Seeders;

use App\Models\Holiday;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        $year = 2026;

        $holidays = [];

        // Regular holidays (fixed dates)
        $holidays[] = [$year . '-01-01', "New Year's Day", 'regular'];
        $holidays[] = [$year . '-04-09', 'Araw ng Kagitingan', 'regular'];
        $holidays[] = [$year . '-05-01', 'Labor Day', 'regular'];
        $holidays[] = [$year . '-06-12', 'Independence Day', 'regular'];
        $holidays[] = [$year . '-11-30', 'Bonifacio Day', 'regular'];
        $holidays[] = [$year . '-12-25', 'Christmas Day', 'regular'];
        $holidays[] = [$year . '-12-30', 'Rizal Day', 'regular'];

        // Movable regular holidays (Holy Week)
        $easter = $this->calculateEasterSunday($year);
        $holidays[] = [$easter->copy()->subDays(3)->toDateString(), 'Maundy Thursday', 'regular'];
        $holidays[] = [$easter->copy()->subDays(2)->toDateString(), 'Good Friday', 'regular'];

        // National Heroes Day: last Monday of August
        $holidays[] = [$this->lastMondayOfAugust($year)->toDateString(), 'National Heroes Day', 'regular'];

        // Special non-working holidays (fixed dates by law)
        $holidays[] = [$year . '-08-21', 'Ninoy Aquino Day', 'special'];
        $holidays[] = [$year . '-02-25', 'EDSA People Power Anniversary', 'special'];
        $holidays[] = [$year . '-11-01', "All Saints' Day", 'special'];
        $holidays[] = [$year . '-12-08', 'Immaculate Conception', 'special'];
        $holidays[] = [$year . '-12-31', 'Last Day of the Year', 'special'];

        // Proclamation-based (default entries when known)
        $holidays[] = [$year . '-02-17', 'Chinese New Year', 'special'];

        foreach ($holidays as [$date, $name, $type]) {
            Holiday::updateOrCreate(
                ['training_center_id' => null, 'date' => $date],
                ['name' => $name, 'type' => $type]
            );
        }
    }

    private function calculateEasterSunday(int $year): Carbon
    {
        // Meeus/Jones/Butcher algorithm
        $a = $year % 19;
        $b = intdiv($year, 100);
        $c = $year % 100;
        $d = intdiv($b, 4);
        $e = $b % 4;
        $f = intdiv($b + 8, 25);
        $g = intdiv($b - $f + 1, 3);
        $h = (19 * $a + $b - $d - $g + 15) % 30;
        $i = intdiv($c, 4);
        $k = $c % 4;
        $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
        $m = intdiv($a + 11 * $h + 22 * $l, 451);
        $month = intdiv($h + $l - 7 * $m + 114, 31);
        $day = (($h + $l - 7 * $m + 114) % 31) + 1;

        return Carbon::createFromDate($year, $month, $day);
    }

    private function lastMondayOfAugust(int $year): Carbon
    {
        $date = Carbon::createFromDate($year, 8, 31);
        while ($date->dayOfWeek !== Carbon::MONDAY) {
            $date->subDay();
        }

        return $date;
    }
}

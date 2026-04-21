<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class HolidayController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user || !$this->canViewHolidays($user)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $trainingCenterId = $this->resolveTrainingCenterId($user);

        $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = Carbon::parse($request->input('start_date'))->toDateString();
            $end = Carbon::parse($request->input('end_date'))->toDateString();
        } else {
            $year = (int) ($request->input('year') ?: Carbon::now()->year);
            $start = Carbon::createFromDate($year, 1, 1)->toDateString();
            $end = Carbon::createFromDate($year, 12, 31)->toDateString();
        }

        $this->ensurePhilippineHolidays($start, $end);

        $query = Holiday::whereBetween('date', [$start, $end]);
        if ($trainingCenterId) {
            $query->where(function ($builder) use ($trainingCenterId) {
                $builder->whereNull('training_center_id')
                    ->orWhere('training_center_id', $trainingCenterId);
            });
        } else {
            $query->whereNull('training_center_id');
        }

        $holidays = $query->orderBy('date')->get();

        $defaultHolidays = $this->buildDefaultHolidayRows($start, $end);
        foreach ($defaultHolidays as $row) {
            Holiday::updateOrCreate(
                ['training_center_id' => null, 'date' => $row['date']],
                ['name' => $row['name'], 'type' => $row['type']]
            );
        }

        $merged = $this->mergeHolidayRows($defaultHolidays, $holidays);

        return response()->json([
            'data' => $merged,
            'range' => [
                'start_date' => $start,
                'end_date' => $end,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user || !$this->canManageHolidays($user)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $trainingCenterId = $this->resolveTrainingCenterId($user);

        if (!$trainingCenterId) {
            return response()->json(['error' => 'Training center not found'], 400);
        }

        $validated = $request->validate([
            'date' => 'required|date',
            'name' => 'required|string|max:255',
            'type' => 'required|in:regular,special',
        ]);

        $date = Carbon::parse($validated['date'])->toDateString();

        $holiday = Holiday::updateOrCreate(
            [
                'training_center_id' => $trainingCenterId,
                'date' => $date,
            ],
            [
                'name' => $validated['name'],
                'type' => $validated['type'],
            ]
        );

        return response()->json(['data' => $holiday], 201);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if (!$user || !$this->canManageHolidays($user)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $trainingCenterId = $this->resolveTrainingCenterId($user);

        $holiday = Holiday::where('id', $id)
            ->where(function ($builder) use ($trainingCenterId) {
                $builder->where('training_center_id', $trainingCenterId)
                    ->orWhereNull('training_center_id');
            })
            ->first();

        if (!$holiday) {
            return response()->json(['error' => 'Holiday not found'], 404);
        }

        if ($holiday->training_center_id === null) {
            return response()->json(['error' => 'Default holidays cannot be removed'], 403);
        }

        $holiday->delete();

        return response()->json(['message' => 'Holiday removed']);
    }

    private function ensurePhilippineHolidays(string $startDate, string $endDate): void
    {
        $startYear = 2000;
        $endYear = 2100;

        $existingYears = Holiday::whereNull('training_center_id')
            ->whereBetween('date', [$startYear . '-01-01', $endYear . '-12-31'])
            ->selectRaw('YEAR(date) as year')
            ->distinct()
            ->pluck('year')
            ->map(fn ($year) => (int) $year)
            ->all();

        $existingLookup = array_flip($existingYears);

        for ($year = $startYear; $year <= $endYear; $year += 1) {
            if (isset($existingLookup[$year])) {
                continue;
            }

            foreach ($this->getPhilippineDefaults($year) as [$date, $name, $type]) {
                Holiday::updateOrCreate(
                    ['training_center_id' => null, 'date' => $date],
                    ['name' => $name, 'type' => $type]
                );
            }
        }
    }

    private function getPhilippineDefaults(int $year): array
    {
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

        $chineseNewYear = $this->getChineseNewYearDate($year);
        if ($chineseNewYear) {
            $holidays[] = [$chineseNewYear, 'Chinese New Year', 'special'];
        }

        return $holidays;
    }

    private function buildDefaultHolidayRows(string $startDate, string $endDate): array
    {
        $startYear = (int) Carbon::parse($startDate)->year;
        $endYear = (int) Carbon::parse($endDate)->year;
        $rows = [];

        for ($year = $startYear; $year <= $endYear; $year += 1) {
            foreach ($this->getPhilippineDefaults($year) as [$date, $name, $type]) {
                if ($date < $startDate || $date > $endDate) {
                    continue;
                }
                $rows[] = [
                    'training_center_id' => null,
                    'date' => $date,
                    'name' => $name,
                    'type' => $type,
                ];
            }
        }

        return $rows;
    }

    private function mergeHolidayRows(array $defaults, $stored)
    {
        $map = [];

        foreach ($defaults as $row) {
            $map[$row['date']] = $row;
        }

        foreach ($stored as $holiday) {
            $date = $holiday->date instanceof Carbon
                ? $holiday->date->toDateString()
                : Carbon::parse($holiday->date)->toDateString();

            $row = [
                'id' => $holiday->id,
                'training_center_id' => $holiday->training_center_id,
                'date' => $date,
                'name' => $holiday->name,
                'type' => $holiday->type,
            ];

            if (!isset($map[$date]) || $holiday->training_center_id !== null) {
                $map[$date] = $row;
            }
        }

        $merged = array_values($map);
        usort($merged, fn ($a, $b) => strcmp($a['date'], $b['date']));

        return $merged;
    }

    private function getChineseNewYearDate(int $year): ?string
    {
        $dates = [
            2000 => '2000-02-05',
            2001 => '2001-01-24',
            2002 => '2002-02-12',
            2003 => '2003-02-01',
            2004 => '2004-01-22',
            2005 => '2005-02-09',
            2006 => '2006-01-29',
            2007 => '2007-02-18',
            2008 => '2008-02-07',
            2009 => '2009-01-26',
            2010 => '2010-02-14',
            2011 => '2011-02-03',
            2012 => '2012-01-23',
            2013 => '2013-02-10',
            2014 => '2014-01-31',
            2015 => '2015-02-19',
            2016 => '2016-02-08',
            2017 => '2017-01-28',
            2018 => '2018-02-16',
            2019 => '2019-02-05',
            2020 => '2020-01-25',
            2021 => '2021-02-12',
            2022 => '2022-02-01',
            2023 => '2023-01-22',
            2024 => '2024-02-10',
            2025 => '2025-01-29',
            2026 => '2026-02-17',
            2027 => '2027-02-06',
            2028 => '2028-01-26',
            2029 => '2029-02-13',
            2030 => '2030-02-03',
            2031 => '2031-01-23',
            2032 => '2032-02-11',
            2033 => '2033-01-31',
            2034 => '2034-02-19',
            2035 => '2035-02-08',
        ];

        return $dates[$year] ?? null;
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

    private function resolveTrainingCenterId($user): ?int
    {
        if ($user->isOwner()) {
            return $user->trainingCenter?->id;
        }

        return $user->training_center_id
            ?? $user->belongsToTrainingCenter?->id
            ?? $user->belongs_to_training_center?->id
            ?? null;
    }

    private function canViewHolidays($user): bool
    {
        if ($user->isOwner() || $user->isHR() || $user->isHRManager() || $user->isManager() || $user->isEmployee()) {
            return true;
        }

        $primaryRole = strtolower((string) ($user->role ?? ''));
        if ((int) ($user->created_by_user_id ?? 0) > 0 && !in_array($primaryRole, ['admin', 'owner', 'member'], true)) {
            return true;
        }

        if (method_exists($user, 'hasAnyPermission')) {
            return $user->hasAnyPermission([
                'calendar_holidays_view',
                'calendar_holidays_manage',
                'calendar_holidays_full_access',
            ]);
        }

        return false;
    }

    private function canManageHolidays($user): bool
    {
        if ($user->isOwner() || $user->isHR() || $user->isHRManager() || $user->isManager()) {
            return true;
        }

        if (method_exists($user, 'hasAnyPermission')) {
            return $user->hasAnyPermission([
                'calendar_holidays_manage',
                'calendar_holidays_full_access',
            ]);
        }

        return false;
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

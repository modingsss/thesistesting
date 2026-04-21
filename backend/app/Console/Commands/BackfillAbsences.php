<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class BackfillAbsences extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:backfill-absences 
                            {start_date : Start date (Y-m-d format)} 
                            {end_date : End date (Y-m-d format)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backfill absence records for a date range';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $startDate = Carbon::parse($this->argument('start_date'));
        $endDate = Carbon::parse($this->argument('end_date'));

        if ($startDate->isAfter($endDate)) {
            $this->error('Start date must be before or equal to end date');
            return 1;
        }

        $this->info("Backfilling absences from {$startDate->toDateString()} to {$endDate->toDateString()}");

        $currentDate = $startDate->copy();
        $totalDays = 0;
        $processedDays = 0;
        $skippedDays = 0;

        while ($currentDate->lte($endDate)) {
            $totalDays++;
            
            $this->info("\n--- Processing: {$currentDate->format('l, F d, Y')} ---");
            
            // Call the mark-absences command for this specific date
            $exitCode = $this->call('attendance:mark-absences', [
                '--date' => $currentDate->toDateString()
            ]);

            if ($exitCode === 0) {
                $processedDays++;
            } else {
                $skippedDays++;
            }

            $currentDate->addDay();
        }

        $this->info("\n=== Backfill Complete ===");
        $this->info("Total days processed: {$totalDays}");
        $this->info("Successfully processed: {$processedDays}");
        $this->info("Skipped: {$skippedDays}");

        return 0;
    }
}

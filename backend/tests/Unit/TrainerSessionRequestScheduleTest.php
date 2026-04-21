<?php

namespace Tests\Unit;

use App\Http\Controllers\API\TrainerSessionRequestController;
use App\Models\TrainerSessionRequest;
use Carbon\Carbon;
use ReflectionMethod;
use Tests\TestCase;

class TrainerSessionRequestScheduleTest extends TestCase
{
    public function test_resolve_approved_schedule_uses_member_preferred_date_and_time(): void
    {
        $controller = new TrainerSessionRequestController();

        $item = new TrainerSessionRequest();
        $item->setRawAttributes([
            'preferred_date' => '2026-04-20',
            'preferred_start_time' => '18:47:00',
            'preferred_end_time' => '19:48:00',
        ], true);

        $method = new ReflectionMethod(TrainerSessionRequestController::class, 'resolveApprovedSchedule');
        $method->setAccessible(true);

        [$start, $end] = $method->invoke($controller, $item);

        $this->assertInstanceOf(Carbon::class, $start);
        $this->assertInstanceOf(Carbon::class, $end);
        $this->assertSame('2026-04-20 18:47:00', $start->copy()->timezone('Asia/Manila')->format('Y-m-d H:i:s'));
        $this->assertSame('2026-04-20 19:48:00', $end->copy()->timezone('Asia/Manila')->format('Y-m-d H:i:s'));
    }

    public function test_resolve_approved_schedule_method_is_not_client_payload_driven(): void
    {
        $method = new ReflectionMethod(TrainerSessionRequestController::class, 'resolveApprovedSchedule');

        // The method accepts only the request model, so client payload cannot override schedule.
        $this->assertSame(1, $method->getNumberOfParameters());
    }
}

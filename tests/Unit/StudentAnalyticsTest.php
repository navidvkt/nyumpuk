<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\StudentAnalytics;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Test logika perhitungan di StudentAnalytics (jam belajar per hari, dll.).
 */
class StudentAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_daily_hours_always_returns_seven_days(): void
    {
        $series = app(StudentAnalytics::class)->dailyHours(
            User::factory()->mahasiswa()->create()
        );

        $this->assertCount(7, $series);
        $this->assertArrayHasKey('label', $series[0]);
        $this->assertArrayHasKey('hours', $series[0]);
    }
}

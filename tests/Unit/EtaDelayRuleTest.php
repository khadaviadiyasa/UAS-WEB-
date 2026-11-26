<?php

namespace Tests\Unit;

use App\Services\EtaService;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class EtaDelayRuleTest extends TestCase
{
    protected EtaService $etaService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->etaService = new EtaService();
    }

    public function test_shipment_is_marked_on_time_when_eta_is_earlier_or_equal(): void
    {
        $expected = Carbon::parse('2026-11-10 12:00:00');
        $estimated = Carbon::parse('2026-11-10 10:00:00'); // 2 hours early

        $result = $this->etaService->calculateDelay($expected, $estimated);

        $this->assertFalse($result['is_delayed']);
        $this->assertEquals(0, $result['delay_hours']);
        $this->assertEquals('NONE', $result['delay_severity']);
    }

    public function test_low_delay_rule_between_zero_and_six_hours(): void
    {
        $expected = Carbon::parse('2026-11-10 12:00:00');
        $estimated = Carbon::parse('2026-11-10 16:00:00'); // 4 hours late

        $result = $this->etaService->calculateDelay($expected, $estimated);

        $this->assertTrue($result['is_delayed']);
        $this->assertEquals(4, $result['delay_hours']);
        $this->assertEquals('LOW', $result['delay_severity']);
    }

    public function test_medium_delay_rule_between_six_and_twenty_four_hours(): void
    {
        $expected = Carbon::parse('2026-11-10 12:00:00');
        $estimated = Carbon::parse('2026-11-11 04:00:00'); // 16 hours late

        $result = $this->etaService->calculateDelay($expected, $estimated);

        $this->assertTrue($result['is_delayed']);
        $this->assertEquals(16, $result['delay_hours']);
        $this->assertEquals('MEDIUM', $result['delay_severity']);
    }

    public function test_high_delay_rule_greater_than_twenty_four_hours(): void
    {
        $expected = Carbon::parse('2026-11-10 12:00:00');
        $estimated = Carbon::parse('2026-11-11 20:00:00'); // 32 hours late

        $result = $this->etaService->calculateDelay($expected, $estimated);

        $this->assertTrue($result['is_delayed']);
        $this->assertEquals(32, $result['delay_hours']);
        $this->assertEquals('HIGH', $result['delay_severity']);
    }
}


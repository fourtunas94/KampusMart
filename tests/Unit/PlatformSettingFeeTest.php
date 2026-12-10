<?php

namespace Tests\Unit;

use App\Models\PlatformSetting;
use PHPUnit\Framework\TestCase;

class PlatformSettingFeeTest extends TestCase
{
    public function test_transfer_and_dana_fees_follow_the_order_total_tiers(): void
    {
        $cases = [
            [10000, 'transfer', 0.0],
            [10001, 'transfer', 1000.0],
            [20000, 'transfer', 1000.0],
            [20001, 'transfer', 2000.0],
            [30000, 'transfer', 2000.0],
            [30001, 'transfer', 3000.0],
            [99999, 'transfer', 9000.0],
            [100000, 'transfer', 12000.0],
            [250000, 'dana', 12000.0],
        ];

        foreach ($cases as [$total, $method, $expectedFee]) {
            $this->assertSame(
                $expectedFee,
                PlatformSetting::calculatePlatformFee($total, $method),
                "Unexpected fee for {$method} order of Rp {$total}."
            );
        }
    }

    public function test_cod_is_never_charged_a_platform_fee(): void
    {
        $this->assertSame(0.0, PlatformSetting::calculatePlatformFee(500000, 'cod'));
    }
}

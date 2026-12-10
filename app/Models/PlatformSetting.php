<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlatformSetting extends Model
{
    protected $table = 'platform_settings';

    private const PLATFORM_FEE_FREE_LIMIT = 10000;
    private const PLATFORM_FEE_TIER_SIZE = 10000;
    private const PLATFORM_FEE_PER_TIER = 1000;
    private const PLATFORM_FEE_CAP_START = 100000;
    private const PLATFORM_FEE_CAP_AMOUNT = 12000;

    protected $fillable = [
        'key',
        'value',
        'description',
    ];

    /**
     * Mengambil nilai pengaturan berdasarkan key.
     */
    public static function getValue(string $key, $default = null)
    {
        return static::where('key', $key)->value('value') ?? $default;
    }

    public static function getPaymentDestinations(): array
    {
        return [
            'bank_name' => static::getValue('incoming_bank_name'),
            'bank_account_name' => static::getValue('incoming_bank_account_name'),
            'bank_account_number' => static::getValue('incoming_bank_account_number'),
            'dana_account_name' => static::getValue('incoming_dana_account_name'),
            'dana_number' => static::getValue('incoming_dana_number'),
        ];
    }

    public static function calculatePlatformFee(float $orderTotal, string $paymentMethod): float
    {
        if ($paymentMethod === 'cod') {
            return 0.0;
        }

        if (!in_array($paymentMethod, ['transfer', 'dana'], true)) {
            throw new \InvalidArgumentException(
                'Metode pembayaran tidak dikenal.'
            );
        }

        if ($orderTotal <= self::PLATFORM_FEE_FREE_LIMIT) {
            return 0.0;
        }

        if ($orderTotal >= self::PLATFORM_FEE_CAP_START) {
            return (float) self::PLATFORM_FEE_CAP_AMOUNT;
        }

        $tiers = (int) ceil($orderTotal / self::PLATFORM_FEE_TIER_SIZE) - 1;

        return (float) ($tiers * self::PLATFORM_FEE_PER_TIER);
    }
}

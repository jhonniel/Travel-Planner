<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomCurrency extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'symbol',
        'locale',
        'decimal_places',
        'is_active',
        'description',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'decimal_places' => 'integer',
    ];

    /**
     * Scope for active currencies
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get all available currencies (built-in + custom)
     */
    public static function getAllAvailable()
    {
        $builtIn = self::getBuiltInCurrencies();
        $custom = self::active()->get()->toArray();

        return array_merge($builtIn, $custom);
    }

    /**
     * Get built-in currencies
     */
    public static function getBuiltInCurrencies()
    {
        return [
            [
                'code' => 'USD',
                'name' => 'US Dollar',
                'symbol' => '$',
                'locale' => 'en_US',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'EUR',
                'name' => 'Euro',
                'symbol' => '€',
                'locale' => 'en_EU',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'GBP',
                'name' => 'British Pound',
                'symbol' => '£',
                'locale' => 'en_GB',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'JPY',
                'name' => 'Japanese Yen',
                'symbol' => '¥',
                'locale' => 'ja_JP',
                'decimal_places' => 0,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'CAD',
                'name' => 'Canadian Dollar',
                'symbol' => 'C$',
                'locale' => 'en_CA',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'AUD',
                'name' => 'Australian Dollar',
                'symbol' => 'A$',
                'locale' => 'en_AU',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'CHF',
                'name' => 'Swiss Franc',
                'symbol' => 'CHF',
                'locale' => 'de_CH',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'CNY',
                'name' => 'Chinese Yuan',
                'symbol' => '¥',
                'locale' => 'zh_CN',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'INR',
                'name' => 'Indian Rupee',
                'symbol' => '₹',
                'locale' => 'en_IN',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'BRL',
                'name' => 'Brazilian Real',
                'symbol' => 'R$',
                'locale' => 'pt_BR',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'MXN',
                'name' => 'Mexican Peso',
                'symbol' => 'MX$',
                'locale' => 'es_MX',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'KRW',
                'name' => 'South Korean Won',
                'symbol' => '₩',
                'locale' => 'ko_KR',
                'decimal_places' => 0,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'SGD',
                'name' => 'Singapore Dollar',
                'symbol' => 'S$',
                'locale' => 'en_SG',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'HKD',
                'name' => 'Hong Kong Dollar',
                'symbol' => 'HK$',
                'locale' => 'en_HK',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'NZD',
                'name' => 'New Zealand Dollar',
                'symbol' => 'NZ$',
                'locale' => 'en_NZ',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
            [
                'code' => 'PHP',
                'name' => 'Philippine Peso',
                'symbol' => '₱',
                'locale' => 'en_PH',
                'decimal_places' => 2,
                'is_active' => true,
                'is_built_in' => true,
            ],
        ];
    }

    /**
     * Find currency by code (built-in or custom)
     */
    public static function findByCode($code)
    {
        // First check custom currencies
        $custom = self::where('code', $code)->where('is_active', true)->first();
        if ($custom) {
            return $custom;
        }

        // Then check built-in currencies
        $builtIn = collect(self::getBuiltInCurrencies())->firstWhere('code', $code);
        if ($builtIn) {
            return (object) $builtIn;
        }

        return null;
    }
}

<?php

namespace App\Helpers;

use App\Models\CustomCurrency;
use NumberFormatter;

class CurrencyHelper
{
    /**
     * Get currency symbol by currency code
     */
    public static function getSymbol($currencyCode)
    {
        $currency = CustomCurrency::findByCode($currencyCode);
        return $currency ? $currency->symbol : '$';
    }

    /**
     * Format amount with currency symbol using PHP Intl extension
     */
    public static function format($amount, $currencyCode = null, $locale = null)
    {
        if (!$currencyCode) {
            $currencyCode = \App\Models\SystemSetting::getDefaultCurrency();
        }

        $currency = CustomCurrency::findByCode($currencyCode);

        if (!$currency) {
            // Fallback to simple formatting
            return '$' . number_format($amount, 2);
        }

        // Use PHP Intl extension if available
        if (extension_loaded('intl') && class_exists('NumberFormatter')) {
            $locale = $locale ?: $currency->locale ?: 'en_US';
            $formatter = new NumberFormatter($locale, NumberFormatter::CURRENCY);

            try {
                return $formatter->formatCurrency($amount, $currencyCode);
            } catch (\Exception $e) {
                // Fallback to simple formatting if Intl fails
                return $currency->symbol . number_format($amount, $currency->decimal_places);
            }
        }

        // Fallback formatting
        return $currency->symbol . number_format($amount, $currency->decimal_places);
    }

    /**
     * Format amount with custom decimal places
     */
    public static function formatWithDecimals($amount, $currencyCode = null, $decimals = null)
    {
        if (!$currencyCode) {
            $currencyCode = \App\Models\SystemSetting::getDefaultCurrency();
        }

        $currency = CustomCurrency::findByCode($currencyCode);
        $decimalPlaces = $decimals ?? ($currency ? $currency->decimal_places : 2);

        $symbol = self::getSymbol($currencyCode);
        return $symbol . number_format($amount, $decimalPlaces);
    }

    /**
     * Get all available currencies (built-in + custom)
     */
    public static function getAvailableCurrencies()
    {
        $currencies = [];
        $allCurrencies = CustomCurrency::getAllAvailable();

        foreach ($allCurrencies as $currency) {
            $currencies[$currency['code']] = $currency['name'] . ' (' . $currency['symbol'] . ')';
        }

        return $currencies;
    }

    /**
     * Get currency details by code
     */
    public static function getCurrencyDetails($currencyCode)
    {
        return CustomCurrency::findByCode($currencyCode);
    }

    /**
     * Check if PHP Intl extension is available
     */
    public static function isIntlAvailable()
    {
        return extension_loaded('intl') && class_exists('NumberFormatter');
    }

    /**
     * Get supported locales for currency formatting
     */
    public static function getSupportedLocales()
    {
        if (!self::isIntlAvailable()) {
            return ['en_US'];
        }

        return [
            'en_US' => 'English (US)',
            'en_GB' => 'English (UK)',
            'en_CA' => 'English (Canada)',
            'en_AU' => 'English (Australia)',
            'en_SG' => 'English (Singapore)',
            'en_HK' => 'English (Hong Kong)',
            'en_NZ' => 'English (New Zealand)',
            'en_IN' => 'English (India)',
            'en_EU' => 'English (Europe)',
            'fr_FR' => 'French (France)',
            'de_DE' => 'German (Germany)',
            'de_CH' => 'German (Switzerland)',
            'es_ES' => 'Spanish (Spain)',
            'es_MX' => 'Spanish (Mexico)',
            'pt_BR' => 'Portuguese (Brazil)',
            'ja_JP' => 'Japanese (Japan)',
            'ko_KR' => 'Korean (South Korea)',
            'zh_CN' => 'Chinese (China)',
            'zh_TW' => 'Chinese (Taiwan)',
            'ru_RU' => 'Russian (Russia)',
            'it_IT' => 'Italian (Italy)',
            'nl_NL' => 'Dutch (Netherlands)',
            'sv_SE' => 'Swedish (Sweden)',
            'no_NO' => 'Norwegian (Norway)',
            'da_DK' => 'Danish (Denmark)',
            'fi_FI' => 'Finnish (Finland)',
            'pl_PL' => 'Polish (Poland)',
            'tr_TR' => 'Turkish (Turkey)',
            'ar_SA' => 'Arabic (Saudi Arabia)',
            'he_IL' => 'Hebrew (Israel)',
            'th_TH' => 'Thai (Thailand)',
            'vi_VN' => 'Vietnamese (Vietnam)',
            'id_ID' => 'Indonesian (Indonesia)',
            'ms_MY' => 'Malay (Malaysia)',
            'tl_PH' => 'Filipino (Philippines)',
        ];
    }

    /**
     * Convert amount between currencies (basic implementation)
     * Note: This is a placeholder. In production, you'd want to integrate with a real exchange rate API
     */
    public static function convert($amount, $fromCurrency, $toCurrency)
    {
        // This is a basic implementation. In production, you'd want to:
        // 1. Use a real exchange rate API (like Fixer.io, CurrencyLayer, etc.)
        // 2. Cache exchange rates
        // 3. Handle rate updates

        if ($fromCurrency === $toCurrency) {
            return $amount;
        }

        // Basic conversion rates (for demo purposes only)
        $rates = [
            'USD' => 1.0,
            'EUR' => 0.85,
            'GBP' => 0.73,
            'JPY' => 110.0,
            'CAD' => 1.25,
            'AUD' => 1.35,
            'CHF' => 0.92,
            'CNY' => 6.45,
            'INR' => 74.0,
            'BRL' => 5.2,
            'MXN' => 20.0,
            'KRW' => 1180.0,
            'SGD' => 1.35,
            'HKD' => 7.8,
            'NZD' => 1.45,
            'PHP' => 50.0,
        ];

        $fromRate = $rates[$fromCurrency] ?? 1.0;
        $toRate = $rates[$toCurrency] ?? 1.0;

        return ($amount / $fromRate) * $toRate;
    }
}

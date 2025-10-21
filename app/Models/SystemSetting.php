<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
        'system_name',
        'system_logo',
        'system_icon',
    ];

    /**
     * Get a setting value by key
     */
    public static function get($key, $default = null)
    {
        $setting = static::where('key', $key)->first();

        if (!$setting) {
            return $default;
        }

        return match ($setting->type) {
            'boolean' => (bool) $setting->value,
            'number' => is_numeric($setting->value) ? (float) $setting->value : $setting->value,
            'json' => json_decode($setting->value, true),
            default => $setting->value,
        };
    }

    /**
     * Set a setting value by key
     */
    public static function set($key, $value, $type = 'string', $description = null)
    {
        $setting = static::where('key', $key)->first();

        if (!$setting) {
            $setting = new static();
            $setting->key = $key;
            $setting->type = $type;
            $setting->description = $description;
        }

        $setting->value = match ($type) {
            'boolean' => $value ? '1' : '0',
            'json' => is_array($value) ? json_encode($value) : $value,
            default => (string) $value,
        };

        $setting->save();
        return $setting;
    }

    /**
     * Get all settings as key-value pairs
     */
    public static function getAll()
    {
        return static::pluck('value', 'key')->toArray();
    }

    /**
     * Get the default currency
     */
    public static function getDefaultCurrency()
    {
        return static::get('default_currency', 'USD');
    }

    /**
     * Set the default currency
     */
    public static function setDefaultCurrency($currency)
    {
        return static::set('default_currency', $currency, 'string', 'Default currency used throughout the system');
    }

    /**
     * Get the system name
     */
    public static function getSystemName()
    {
        $setting = static::where('key', 'system_branding')->first();
        return $setting ? $setting->system_name : 'Travel Planner';
    }

    /**
     * Get the system logo
     */
    public static function getSystemLogo()
    {
        $setting = static::where('key', 'system_branding')->first();
        return $setting && $setting->system_logo ? asset('storage/' . $setting->system_logo) : null;
    }

    /**
     * Get the system icon
     */
    public static function getSystemIcon()
    {
        $setting = static::where('key', 'system_branding')->first();
        return $setting && $setting->system_icon ? asset('storage/' . $setting->system_icon) : null;
    }

    /**
     * Set system branding
     */
    public static function setSystemBranding($name, $logo = null, $icon = null)
    {
        $setting = static::where('key', 'system_branding')->first();

        if (!$setting) {
            $setting = new static();
            $setting->key = 'system_branding';
            $setting->type = 'json';
            $setting->description = 'System branding settings including name, logo, and icon';
        }

        $setting->system_name = $name;
        $setting->system_logo = $logo;
        $setting->system_icon = $icon;
        $setting->save();

        return $setting;
    }

    /**
     * Get system branding data
     */
    public static function getSystemBranding()
    {
        $setting = static::where('key', 'system_branding')->first();

        if (!$setting) {
            return [
                'name' => 'Travel Planner',
                'logo' => null,
                'icon' => null,
            ];
        }

        return [
            'name' => $setting->system_name ?? 'Travel Planner',
            'logo' => $setting->system_logo ? asset('storage/' . $setting->system_logo) : null,
            'icon' => $setting->system_icon ? asset('storage/' . $setting->system_icon) : null,
        ];
    }
}

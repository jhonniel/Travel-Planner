<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class ThemeHelper
{
    /**
     * Get the current user's theme preference
     */
    public static function getCurrentTheme()
    {
        if (Auth::check()) {
            $userTheme = Auth::user()->theme_preference;

            // If user has system preference, detect system theme
            if ($userTheme === 'system') {
                return self::detectSystemTheme();
            }

            return $userTheme;
        }

        // Default to system theme for guests
        return self::detectSystemTheme();
    }

    /**
     * Detect system theme preference
     */
    public static function detectSystemTheme()
    {
        // This will be handled by JavaScript on the frontend
        // For now, default to light mode
        return 'light';
    }

    /**
     * Get theme classes for HTML element
     */
    public static function getThemeClasses()
    {
        $theme = self::getCurrentTheme();
        return "theme-{$theme}";
    }

    /**
     * Get theme data attribute for JavaScript
     */
    public static function getThemeDataAttribute()
    {
        $theme = self::getCurrentTheme();
        return "data-theme=\"{$theme}\"";
    }

    /**
     * Get available theme options
     */
    public static function getThemeOptions()
    {
        return [
            'light' => [
                'label' => 'Light Mode',
                'icon' => 'fas fa-sun',
                'description' => 'Clean and bright interface'
            ],
            'dark' => [
                'label' => 'Dark Mode',
                'icon' => 'fas fa-moon',
                'description' => 'Easy on the eyes in low light'
            ],
            'system' => [
                'label' => 'System',
                'icon' => 'fas fa-desktop',
                'description' => 'Follows your system preference'
            ]
        ];
    }
}

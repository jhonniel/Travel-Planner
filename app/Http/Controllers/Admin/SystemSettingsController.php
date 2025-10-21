<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SystemSettingsController extends Controller
{
    public function index()
    {
        $branding = SystemSetting::getSystemBranding();

        // Get custom currencies - look for all custom currency settings
        $customCurrencySettings = SystemSetting::where('key', 'like', 'custom_currency_%')->get();
        $customCurrencies = [];

        foreach ($customCurrencySettings as $setting) {
            $currencyData = json_decode($setting->value, true);
            if ($currencyData) {
                $customCurrencies[] = $currencyData;
            }
        }

        return view('admin.settings.index', compact('branding', 'customCurrencies'));
    }

    public function updateBranding(Request $request)
    {
        $request->validate([
            'system_name' => 'required|string|max:255',
            'system_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'system_icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ]);

        $logoPath = null;
        $iconPath = null;

        // Handle logo upload
        if ($request->hasFile('system_logo')) {
            $logo = $request->file('system_logo');
            $logoName = 'system-logo-' . time() . '.' . $logo->getClientOriginalExtension();
            $logoPath = $logo->storeAs('system', $logoName, 'public');
        }

        // Handle icon upload
        if ($request->hasFile('system_icon')) {
            $icon = $request->file('system_icon');
            $iconName = 'system-icon-' . time() . '.' . $icon->getClientOriginalExtension();
            $iconPath = $icon->storeAs('system', $iconName, 'public');
        }

        // Get current branding to preserve existing files if not updated
        $currentBranding = SystemSetting::where('key', 'system_branding')->first();

        if (!$logoPath && $currentBranding && $currentBranding->system_logo) {
            $logoPath = $currentBranding->system_logo;
        }

        if (!$iconPath && $currentBranding && $currentBranding->system_icon) {
            $iconPath = $currentBranding->system_icon;
        }

        SystemSetting::setSystemBranding(
            $request->system_name,
            $logoPath,
            $iconPath
        );

        return redirect()->route('admin.settings')->with('success', 'System branding updated successfully!');
    }

    public function updateCurrency(Request $request)
    {
        $request->validate([
            'default_currency' => 'required|string|max:10',
        ]);

        SystemSetting::setDefaultCurrency($request->default_currency);

        return redirect()->route('admin.settings')->with('success', 'Default currency updated successfully!');
    }

    public function addCustomCurrency(Request $request)
    {
        $request->validate([
            'currency_code' => 'required|string|max:10|unique:system_settings,key',
            'currency_name' => 'required|string|max:100',
            'currency_symbol' => 'required|string|max:10',
        ]);

        $currencyData = [
            'code' => strtoupper($request->currency_code),
            'name' => $request->currency_name,
            'symbol' => $request->currency_symbol,
        ];

        SystemSetting::set(
            'custom_currency_' . strtolower($request->currency_code),
            json_encode($currencyData),
            'json',
            'Custom currency: ' . $request->currency_name
        );

        return redirect()->route('admin.settings')->with('success', 'Custom currency added successfully!');
    }

    public function removeCustomCurrency($code)
    {
        $setting = SystemSetting::where('key', 'custom_currency_' . strtolower($code))->first();

        if ($setting) {
            $setting->delete();
            return redirect()->route('admin.settings')->with('success', 'Custom currency removed successfully!');
        }

        return redirect()->route('admin.settings')->with('error', 'Currency not found!');
    }

    public function updateAuthPages(Request $request)
    {
        $request->validate([
            'login_background' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'register_background' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
            'login_welcome_title' => 'nullable|string|max:255',
            'login_welcome_subtitle' => 'nullable|string|max:255',
            'login_welcome_description' => 'nullable|string|max:500',
            'register_welcome_title' => 'nullable|string|max:255',
            'register_welcome_subtitle' => 'nullable|string|max:255',
            'register_welcome_description' => 'nullable|string|max:500',
        ]);

        // Handle login background upload
        if ($request->hasFile('login_background')) {
            $loginBg = $request->file('login_background');
            $loginBgName = 'auth-login-bg-' . time() . '.' . $loginBg->getClientOriginalExtension();
            $loginBgPath = $loginBg->storeAs('system/auth', $loginBgName, 'public');
            SystemSetting::set('auth_login_background', $loginBgPath, 'string', 'Login page background image');
        }

        // Handle register background upload
        if ($request->hasFile('register_background')) {
            $registerBg = $request->file('register_background');
            $registerBgName = 'auth-register-bg-' . time() . '.' . $registerBg->getClientOriginalExtension();
            $registerBgPath = $registerBg->storeAs('system/auth', $registerBgName, 'public');
            SystemSetting::set('auth_register_background', $registerBgPath, 'string', 'Register page background image');
        }

        // Update welcome text settings
        if ($request->filled('login_welcome_title')) {
            SystemSetting::set('auth_login_title', $request->login_welcome_title, 'string', 'Login page welcome title');
        }

        if ($request->filled('login_welcome_subtitle')) {
            SystemSetting::set('auth_login_subtitle', $request->login_welcome_subtitle, 'string', 'Login page welcome subtitle');
        }

        if ($request->filled('login_welcome_description')) {
            SystemSetting::set('auth_login_description', $request->login_welcome_description, 'string', 'Login page welcome description');
        }

        if ($request->filled('register_welcome_title')) {
            SystemSetting::set('auth_register_title', $request->register_welcome_title, 'string', 'Register page welcome title');
        }

        if ($request->filled('register_welcome_subtitle')) {
            SystemSetting::set('auth_register_subtitle', $request->register_welcome_subtitle, 'string', 'Register page welcome subtitle');
        }

        if ($request->filled('register_welcome_description')) {
            SystemSetting::set('auth_register_description', $request->register_welcome_description, 'string', 'Register page welcome description');
        }

        return redirect()->route('admin.settings')->with('success', 'Authentication pages customization updated successfully!');
    }

    public function sendNotification(Request $request)
    {
        $request->validate([
            'notification_type' => 'required|string|in:system_maintenance,system_update,new_feature,announcement,important',
            'recipients' => 'required|string|in:all,specific',
            'selected_users' => 'required_if:recipients,specific|array',
            'selected_users.*' => 'exists:users,id',
            'notification_title' => 'required|string|max:255',
            'notification_message' => 'required|string|max:1000',
            'priority' => 'required|string|in:normal,high,urgent',
        ]);

        // Get target users
        if ($request->recipients === 'all') {
            $targetUsers = \App\Models\User::where('role', 'user')->get();
        } else {
            $targetUsers = \App\Models\User::whereIn('id', $request->selected_users ?? [])->get();
        }

        if ($targetUsers->isEmpty()) {
            return redirect()->route('admin.settings')->with('error', 'No users selected to receive the notification.');
        }

        // Create notification type mapping
        $typeMapping = [
            'system_maintenance' => 'System Maintenance',
            'system_update' => 'System Update',
            'new_feature' => 'New Feature',
            'announcement' => 'General Announcement',
            'important' => 'Important Notice',
        ];

        $notificationType = $typeMapping[$request->notification_type] ?? 'General Announcement';

        // Send notification to each user
        $sentCount = 0;
        foreach ($targetUsers as $user) {
            $user->notifications()->create([
                'type' => 'admin_notification',
                'title' => $request->notification_title,
                'message' => $request->notification_message,
                'data' => [
                    'notification_type' => $request->notification_type,
                    'priority' => $request->priority,
                    'sent_by' => auth()->id(),
                    'sent_at' => now()->toISOString(),
                ],
            ]);
            $sentCount++;
        }

        // Log the notification sending
        \Log::info('Admin notification sent', [
            'admin_id' => auth()->id(),
            'admin_name' => auth()->user()->name,
            'notification_type' => $request->notification_type,
            'recipients' => $request->recipients,
            'target_count' => $sentCount,
            'title' => $request->notification_title,
            'priority' => $request->priority,
        ]);

        $message = "Notification sent successfully to {$sentCount} user" . ($sentCount > 1 ? 's' : '') . "!";
        return redirect()->route('admin.settings')->with('success', $message);
    }

    public function updateSocialMedia(Request $request)
    {
        $request->validate([
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
        ]);

        // Update social media URLs
        $socialMediaFields = [
            'facebook_url' => 'social_facebook_url',
            'twitter_url' => 'social_twitter_url',
            'instagram_url' => 'social_instagram_url',
            'youtube_url' => 'social_youtube_url',
            'linkedin_url' => 'social_linkedin_url',
            'tiktok_url' => 'social_tiktok_url',
        ];

        foreach ($socialMediaFields as $field => $settingKey) {
            if ($request->filled($field)) {
                SystemSetting::set($settingKey, $request->$field, 'string', ucfirst(str_replace('_', ' ', $field)) . ' social media URL');
            } else {
                // Remove the setting if empty
                SystemSetting::where('key', $settingKey)->delete();
            }
        }

        // Log the social media update
        \Log::info('Social media links updated', [
            'admin_id' => auth()->id(),
            'admin_name' => auth()->user()->name,
            'updated_links' => $request->only(array_keys($socialMediaFields)),
        ]);

        return redirect()->route('admin.settings')->with('success', 'Social media links updated successfully!');
    }
}

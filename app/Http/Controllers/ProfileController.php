<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Debug: Log the request data
        \Log::info('Profile update request', [
            'user_id' => $user->id,
            'has_avatar_file' => $request->hasFile('avatar'),
            'avatar_file_name' => $request->hasFile('avatar') ? $request->file('avatar')->getClientOriginalName() : null,
            'avatar_file_size' => $request->hasFile('avatar') ? $request->file('avatar')->getSize() : null,
            'validated_data' => $request->validated(),
        ]);

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            try {
                $avatarFile = $request->file('avatar');

                \Log::info('Avatar upload attempt', [
                    'user_id' => $user->id,
                    'file_name' => $avatarFile->getClientOriginalName(),
                    'file_size' => $avatarFile->getSize(),
                    'file_mime' => $avatarFile->getMimeType(),
                    'file_path' => $avatarFile->getPathname(),
                    'is_valid' => $avatarFile->isValid(),
                ]);

                // Delete old avatar if exists
                if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                    \Storage::disk('public')->delete($user->avatar);
                }

                // Store new avatar
                $avatarPath = $avatarFile->store('avatars', 'public');
                $user->avatar = $avatarPath;

                \Log::info('Avatar uploaded successfully', [
                    'user_id' => $user->id,
                    'avatar_path' => $avatarPath,
                    'full_url' => asset('storage/' . $avatarPath),
                ]);
            } catch (\Exception $e) {
                \Log::error('Avatar upload failed', [
                    'user_id' => $user->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);

                return Redirect::route('profile.edit')->with('error', 'Failed to upload avatar: ' . $e->getMessage());
            }
        }

        // Update other profile fields
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'Profile updated successfully!');
    }

    /**
     * Update user's theme preference
     */
    public function updateTheme(Request $request)
    {
        $request->validate([
            'theme' => 'required|in:light,dark,system'
        ]);

        $user = $request->user();
        $user->update(['theme_preference' => $request->theme]);

        return response()->json([
            'success' => true,
            'message' => 'Theme preference updated successfully',
            'theme' => $request->theme
        ]);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

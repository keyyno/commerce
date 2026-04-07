<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle callback from Google
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Check if user already exists by google_id
            $user = User::where('google_id', $googleUser->getId())->first();

            if (!$user) {
                // Check if email already exists (registered manually)
                $user = User::where('email', $googleUser->getEmail())->first();

                if ($user) {
                    // Link existing account with Google
                    $user->update([
                        'google_id'     => $googleUser->getId(),
                        'google_avatar' => $googleUser->getAvatar(),
                    ]);
                } else {
                    // Create new user
                    $user = User::create([
                        'name'          => $googleUser->getName(),
                        'email'         => $googleUser->getEmail(),
                        'google_id'     => $googleUser->getId(),
                        'google_avatar' => $googleUser->getAvatar(),
                        'password'      => Str::random(24),
                        'role'          => 'user',
                    ]);
                }
            } else {
                // Update avatar
                $user->update([
                    'google_avatar' => $googleUser->getAvatar(),
                ]);
            }

            Auth::login($user, true);

            return redirect('/')->with('success', 'Berhasil login dengan Google!');

        } catch (\Exception $e) {
            Log::error('Google Login Error: ' . $e->getMessage());
            return redirect('/login')->withErrors([
                'email' => 'Gagal login dengan Google: ' . $e->getMessage(),
            ]);
        }
    }
}

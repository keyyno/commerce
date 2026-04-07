<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | STEP 1 - VERIFY EMAIL
    |--------------------------------------------------------------------------
    */
    public function showEmailForm()
    {
        return view('auth.forgot-email');
    }

    public function sendPin(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'Email tidak terdaftar di sistem kami.',
        ]);

        $user = User::where('email', $request->email)->first();

        $pin = rand(10000, 99999);

        $user->update([
            'reset_pin' => $pin,
            'reset_pin_expired_at' => Carbon::now()->addMinutes(10),
        ]);

        // Kirim email
        Mail::raw("Kode reset password Anda adalah: $pin\n\nKode ini berlaku selama 10 menit.\nJika Anda tidak meminta reset password, abaikan email ini.", function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Reset Password PIN - Terra Trail');
        });

        Session::put('reset_email', $user->email);

        return redirect('/verify-pin');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 2 - VERIFY 5-DIGIT PIN
    |--------------------------------------------------------------------------
    */
    public function showPinForm()
    {
        if (!Session::has('reset_email')) {
            return redirect()->route('forgot.password');
        }

        return view('auth.verify-pin');
    }

    public function verifyPin(Request $request)
    {
        $request->validate([
            'pin' => 'required|digits:5',
        ]);

        $email = Session::get('reset_email');

        $user = User::where('email', $email)
                    ->where('reset_pin', $request->pin)
                    ->where('reset_pin_expired_at', '>', Carbon::now())
                    ->first();

        if (!$user) {
            return back()->withErrors(['pin' => 'PIN tidak valid atau sudah kadaluarsa. Silakan coba lagi.']);
        }

        // Mark pin as verified
        Session::put('reset_pin_verified', true);

        return redirect('/reset-password');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 3 - SET NEW PASSWORD
    |--------------------------------------------------------------------------
    */
    public function showResetForm()
    {
        if (!Session::has('reset_email') || !Session::has('reset_pin_verified')) {
            return redirect()->route('forgot.password');
        }

        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:6',
        ]);

        $email = Session::get('reset_email');

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('forgot.password');
        }

        $user->update([
            'password' => $request->password,
            'reset_pin' => null,
            'reset_pin_expired_at' => null,
        ]);

        Session::forget(['reset_email', 'reset_pin_verified']);

        return redirect('/login')->with('success', 'Password berhasil diubah! Silakan login.');
    }
}
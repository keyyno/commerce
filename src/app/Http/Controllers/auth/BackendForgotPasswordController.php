<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class BackendForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | STEP 1 - FORM INPUT EMAIL
    |--------------------------------------------------------------------------
    */
    public function showEmailForm()
    {
        return view('auth.backend-forgot-email');
    }

    public function sendPin(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Hanya admin & staff
        $user = User::where('email', $request->email)
            ->whereIn('role', ['admin', 'staff'])
            ->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak terdaftar sebagai admin atau staff.'
            ]);
        }

        // Generate PIN 5 digit
        $pin = rand(10000, 99999);

        $user->update([
            'reset_pin' => $pin,
            'reset_pin_expired_at' => Carbon::now()->addMinutes(10),
        ]);

        // Kirim email
        Mail::raw("Kode reset password backend Anda adalah: $pin", function ($message) use ($user) {
            $message->to($user->email)
                ->subject('Backend Reset Password PIN');
        });

        Session::put('backend_reset_email', $user->email);

        return redirect()->route('backend.verify.pin');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 2 - FORM INPUT PIN
    |--------------------------------------------------------------------------
    */
    public function showPinForm()
    {
        if (!Session::has('backend_reset_email')) {
            return redirect()->route('backend.forgot.password');
        }

        return view('auth.backend-verify-pin');
    }

    public function verifyPin(Request $request)
    {
        $request->validate([
            'pin' => 'required|digits:5',
        ]);

        $email = Session::get('backend_reset_email');

        $user = User::where('email', $email)
            ->where('reset_pin', $request->pin)
            ->where('reset_pin_expired_at', '>', Carbon::now())
            ->first();

        if (!$user) {
            return back()->withErrors([
                'pin' => 'PIN tidak valid atau sudah kadaluarsa.'
            ]);
        }

        Session::put('backend_pin_verified', true);

        return redirect()->route('backend.reset.password');
    }

    /*
    |--------------------------------------------------------------------------
    | STEP 3 - RESET PASSWORD BARU
    |--------------------------------------------------------------------------
    */
    public function showResetForm()
    {
        if (!Session::has('backend_reset_email') || !Session::has('backend_pin_verified')) {
            return redirect()->route('backend.forgot.password');
        }

        return view('auth.backend-reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $email = Session::get('backend_reset_email');

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('backend.forgot.password');
        }

        $user->update([
            'password' => $request->password,
            'reset_pin' => null,
            'reset_pin_expired_at' => null,
        ]);

        Session::forget(['backend_reset_email', 'backend_pin_verified']);

        return redirect()->route('backend.login')
            ->with('success', 'Password backend berhasil diubah.');
    }
}
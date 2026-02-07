<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    // Login Views & Logic
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'Login successful! Welcome back.');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    // Register Views & Logic
    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Account created successfully!');
    }

    // Logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
    // Forgot Password & OTP
    public function showForgotPassword() {
        return view('auth.forgot-password');
    }

    public function sendOtp(Request $request) {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $otp = (string) rand(100000, 999999);
        $email = $request->email;

        // Save OTP
        DB::table('otps')->updateOrInsert(
            ['email' => $email],
            [
                'otp' => $otp,
                'expires_at' => now()->addSeconds(120), // 2 minutes
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        // Send Email using Mailable
        try {
            Mail::to($email)->send(new \App\Mail\OtpMail($otp));
            Log::info("OTP email sent successfully to: $email");
        } catch (\Exception $e) {
            // Log error and fallback
            Log::error("Failed to send OTP email to $email: " . $e->getMessage());
            Log::info("OTP for $email (check logs): $otp");
        }

        // Store email in session for OTP verification
        session(['reset_email' => $email]);
        
        return redirect()->route('password.verify.form', ['email' => $email])->with('status', 'OTP sent to your email. Please check your inbox (or logs if in development).');
    }

    public function showVerifyOtp(Request $request) {
        $email = $request->query('email') ?? session('reset_email');
        if (!$email) {
            return redirect()->route('password.request')->with('error', 'Please enter your email address first.');
        }
        // Store email in session if not already stored
        if (!session('reset_email')) {
            session(['reset_email' => $email]);
        }
        return view('auth.verify-otp', ['email' => $email]);
    }

    public function verifyOtp(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6'
        ]);

        $record = DB::table('otps')->where('email', $request->email)
                    ->where('otp', (string) $request->otp)
                    ->where('expires_at', '>', now())
                    ->first();

        if (!$record) {
            return back()->with('error', 'Invalid or expired OTP.');
        }

        // Valid OTP, store in session
        session(['verified_email' => $request->email]);
        
        // Clean up the used OTP
        DB::table('otps')->where('email', $request->email)->where('otp', (string) $request->otp)->delete();

        return redirect()->route('password.reset')->with('status', 'OTP verified successfully! Please set your new password.');
    }

    public function showResetPassword() {
        if (!session('verified_email')) {
            return redirect()->route('password.request');
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request) {
        $request->validate([
            'password' => 'required|string|min:8|confirmed'
        ]);

        $email = session('verified_email');
        if (!$email) {
             return redirect()->route('password.request')->withErrors(['email' => 'Session expired. Please verify OTP again.']);
        }

        $user = User::where('email', $email)->first();
        if ($user) {
            $user->password = Hash::make($request->password);
            $user->save();
        }

        // Cleanup
        DB::table('otps')->where('email', $email)->delete();
        session()->forget('verified_email');

        return redirect()->route('login')->with('success', 'Password reset successful! Please login.');
    }
}

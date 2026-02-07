@extends('layouts.app')

@push('styles')
<style>
    .auth-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        padding: 2rem;
    }
    .auth-card {
        background: rgba(30, 41, 59, 0.7);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 3rem;
        border-radius: 20px;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        color: #fff;
    }
    .auth-title {
        text-align: center;
        font-size: 2rem;
        margin-bottom: 2rem;
        font-weight: 700;
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
</style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h2 class="auth-title">Verify OTP</h2>
        
        <p style="text-align: center; color: #94a3b8; margin-bottom: 2rem;">Enter the 6-digit code sent to your email.</p>

        @if(session('status'))
            <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.3); color: #34d399; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center;">
                {{ session('status') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center;">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.verify') }}" method="POST">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? request()->email ?? session('reset_email') }}">
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #cbd5e1;">OTP Code</label>
                <input type="text" name="otp" required placeholder="123456" maxlength="6" style="width: 100%; padding: 12px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; color: white; outline: none; transition: border-color 0.3s; text-align: center; letter-spacing: 5px; font-size: 1.2rem; border-color: rgba(255, 255, 255, 0.1);">
            </div>

            <div style="text-align: center; margin-bottom: 1.5rem;">
                <p id="timer-text" style="color: #94a3b8; font-size: 0.9rem;">Code expires in: <span id="otp-timer" style="color: #0ea5e9; font-weight: 600;">02:00</span></p>
                
                <!-- Resend Option (Hidden by default) -->
                <div id="resend-container" style="display: none; margin-top: 10px;">
                    <p style="color: #ef4444; font-size: 0.9rem; margin-bottom: 8px;">Code Expired</p>
                    <a href="#" onclick="document.getElementById('resendForm').submit(); return false;" style="color: #0ea5e9; font-weight: 600; text-decoration: none; font-size: 0.95rem; border-bottom: 1px dashed #0ea5e9;">
                        Resend OTP Code
                    </a>
                </div>
            </div>

            <button type="submit" id="verifyBtn" style="width: 100%; padding: 14px; background: linear-gradient(135deg, #0ea5e9, #6366f1); color: white; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: transform 0.2s; font-size: 1rem;">
                Verify Code
            </button>
        </form>
        
        <!-- Hidden Resend Form -->
        <form id="resendForm" action="{{ route('password.email') }}" method="POST" style="display: none;">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? request()->email ?? session('reset_email') }}">
        </form>

        <script>
            function startTimer(duration, display) {
                var timer = duration, minutes, seconds;
                var interval = setInterval(function () {
                    minutes = parseInt(timer / 60, 10);
                    seconds = parseInt(timer % 60, 10);

                    minutes = minutes < 10 ? "0" + minutes : minutes;
                    seconds = seconds < 10 ? "0" + seconds : seconds;

                    display.textContent = minutes + ":" + seconds;

                    if (--timer < 0) {
                        clearInterval(interval);
                        // Hide timer, show resend
                        document.getElementById('timer-text').style.display = 'none';
                        document.getElementById('resend-container').style.display = 'block';
                        
                        // Visualize disabled state for verify button
                        var btn = document.getElementById('verifyBtn');
                        btn.style.opacity = '0.5';
                        btn.style.cursor = 'not-allowed';
                        btn.disabled = true;
                    }
                }, 1000);
            }

            window.onload = function () {
                var twoMinutes = 120, // 2 minutes (120 seconds) to match server expiration
                    display = document.querySelector('#otp-timer');
                if (display) {
                    startTimer(twoMinutes, display);
                }
            };
        </script>
    </div>
</div>
@endsection

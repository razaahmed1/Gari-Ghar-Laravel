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
    .auth-btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #0ea5e9, #6366f1);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        margin-top: 1rem;
    }
    .auth-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(14, 165, 233, 0.4);
    }
    .auth-link {
        display: block;
        text-align: center;
        margin-top: 1.5rem;
        color: #94a3b8;
        text-decoration: none;
        font-size: 0.9rem;
    }
    .auth-link:hover {
        color: #38bdf8;
    }
</style>
@endpush

@section('content')
<div class="auth-container">
    <div class="auth-card">
        <h2 class="auth-title">Create Account</h2>
        
        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="pro-input" required value="{{ old('name') }}" placeholder="John Doe">
                @error('name')
                    <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="pro-input" required value="{{ old('email') }}" placeholder="john@example.com">
                @error('email')
                    <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="regPassword" class="pro-input" required placeholder="Min 8 characters">
                    <i class="fas fa-eye password-toggle" onclick="togglePassword('regPassword', this)"></i>
                </div>
                <span style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;"><i class="fas fa-info-circle"></i> Must be at least 8 characters</span>
                @error('password')
                    <span style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password_confirmation" id="regConfirm" class="pro-input" required placeholder="Confirm password">
                    <i class="fas fa-eye password-toggle" onclick="togglePassword('regConfirm', this)"></i>
                </div>
            </div>

            <script>
                function togglePassword(inputId, icon) {
                    const input = document.getElementById(inputId);
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                        icon.style.color = '#0ea5e9';
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                        icon.style.color = '#94a3b8';
                    }
                }

                // Attach listeners to both password fields
                ['regPassword', 'regConfirm'].forEach(id => {
                    document.getElementById(id).addEventListener('input', function() {
                        const icon = this.nextElementSibling;
                        if (this.value.length > 0) {
                            icon.classList.add('visible');
                        } else {
                            icon.classList.remove('visible');
                        }
                    });
                });
            </script>

            <!-- ...membership selection removed for simple registration... -->

            <button type="submit" class="auth-btn">Register</button>

            <a href="{{ route('login') }}" class="auth-link">Already have an account? Login</a>
        </form>
    </div>
</div>
@endsection

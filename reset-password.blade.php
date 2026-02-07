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
        <h2 class="auth-title">Reset Password</h2>
        
        <p style="text-align: center; color: #94a3b8; margin-bottom: 2rem;">Enter your new password.</p>

        @if(session('status'))
            <div style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.3); color: #34d399; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center;">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 1rem; border-radius: 12px; margin-bottom: 1.5rem; text-align: center;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: #cbd5e1;">New Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="resetPass" required placeholder="Min 8 characters" style="width: 100%; padding: 12px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; color: white; outline: none; transition: border-color 0.3s; border-color: rgba(255, 255, 255, 0.1);">
                    <i class="fas fa-eye password-toggle" onclick="togglePassword('resetPass', this)"></i>
                </div>
            </div>

            <div class="form-group">
                <label style="display: block; margin-bottom: 0.5rem; color: #cbd5e1;">Confirm Password</label>
                <div class="password-wrapper">
                    <input type="password" name="password_confirmation" id="resetConfirm" required placeholder="Confirm password" style="width: 100%; padding: 12px; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 8px; color: white; outline: none; transition: border-color 0.3s; border-color: rgba(255, 255, 255, 0.1);">
                    <i class="fas fa-eye password-toggle" onclick="togglePassword('resetConfirm', this)"></i>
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

                // Attach listeners for visibility
                ['resetPass', 'resetConfirm'].forEach(id => {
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

            <button type="submit" style="width: 100%; padding: 14px; margin-top: 1.5rem; background: linear-gradient(135deg, #0ea5e9, #6366f1); color: white; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: transform 0.2s; font-size: 1rem;">
                Reset Password
            </button>
        </form>
    </div>
</div>
@endsection

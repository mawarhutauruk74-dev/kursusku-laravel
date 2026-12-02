@extends('layouts.app')

@section('title', 'Login - KursusKu')

@push('styles')
<style>
    .login-wrapper {
        min-height: 75vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
    }

    .login-card {
        width: 100%;
        max-width: 470px;
        background: #fff;
        padding: 40px;
        border-radius: 20px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 10px 35px rgba(31,41,55,.07);
    }

    .login-back {
        display: inline-block;
        color: #6b7280;
        text-decoration: none;
        font-size: 13px;
        margin-bottom: 25px;
    }

    .login-back:hover,
    .forgot-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .login-badge {
        display: inline-block;
        background: #eff6ff;
        color: #2563eb;
        padding: 8px 13px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 18px;
    }

    .login-title {
        color: #1f2937;
        font-weight: 800;
        font-size: 32px;
        margin-bottom: 10px;
    }

    .login-subtitle {
        color: #6b7280;
        font-size: 13px;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .login-card .form-label {
        color: #374151;
        font-size: 13px;
        margin-bottom: 9px;
    }

    .login-card .form-control {
        padding: 14px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        font-size: 13px;
    }

    .login-card .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.10);
    }

    .login-field {
        margin-bottom: 22px;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .form-control {
        padding-right: 85px;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .login-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 27px;
    }

    .login-options .form-check-label {
        color: #6b7280;
        font-size: 12px;
    }

    .login-options .form-check-input {
        cursor: pointer;
    }

    .login-options .form-check-input:checked {
        background-color: #2563eb;
        border-color: #2563eb;
    }

    .forgot-link {
        color: #2563eb;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
    }

    .login-btn {
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 15px;
        font-weight: 700;
        font-size: 14px;
        width: 100%;
        transition: .2s;
    }

    .login-btn:hover {
        background: #1d4ed8;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(37,99,235,.18);
    }

    .login-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 27px 0 18px;
    }

    .login-divider::before,
    .login-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #e5e7eb;
    }

    .login-divider span {
        color: #9ca3af;
        font-size: 10px;
        letter-spacing: 1px;
    }

    .login-info {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px;
        border: 1px solid #e5e7eb;
        background: #f9fafb;
        border-radius: 12px;
    }

    .login-info-icon {
        font-size: 25px;
    }

    .login-info-title {
        color: #374151;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .login-info-text {
        color: #9ca3af;
        font-size: 11px;
        line-height: 1.6;
        margin: 0;
    }

    .login-security,
    .login-footer {
        color: #9ca3af;
        font-size: 11px;
        text-align: center;
        margin-top: 22px;
    }

    @media (max-width: 576px) {
        .login-card {
            padding: 28px 22px;
        }

        .login-title {
            font-size: 28px;
        }

        .login-options {
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@section('content')

<div class="login-wrapper">
    <div class="login-card">

        <a href="{{ route('registration') }}" class="login-back">
            ← Kembali ke Pendaftaran
        </a>

        <span class="login-badge">
            AKSES AKUN KURSUSKU
        </span>

        <h2 class="login-title">
            Selamat datang 👋
        </h2>

        <p class="login-subtitle">
            Masuk ke akun Anda untuk melanjutkan aktivitas
            pembelajaran dan mengelola pendaftaran kursus di KursusKu.
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="login-field">
                <label for="login" class="form-label fw-semibold">
                    Username atau Email
                </label>

                <input
                    type="text"
                    name="login"
                    id="login"
                    class="form-control"
                    placeholder="Masukkan username atau email"
                    value="{{ old('login') }}"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="login-field">
                <label for="password" class="form-label fw-semibold">
                    Password
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword">
                        Lihat
                    </button>
                </div>
            </div>

            <div class="login-options">
                <div class="form-check">
                    <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                        class="form-check-input"
                        value="1"
                    >

                    <label for="remember" class="form-check-label">
                        Remember Me
                    </label>
                </div>

                <a href="{{ route('password.request') }}"
                   class="forgot-link">
                    Forgot Password?
                </a>
            </div>

            <button type="submit" class="login-btn">
                Masuk ke Dashboard &nbsp; →
            </button>
        </form>

        <div class="login-divider">
            <span>INFORMASI AKUN</span>
        </div>

        <div class="login-info">
            <div class="login-info-icon">🎓</div>

            <div>
                <div class="login-info-title">
                    Admin / Operator
                </div>

                <p class="login-info-text">
                    Gunakan username atau email dan password
                    yang sudah terdaftar untuk mengakses KursusKu.
                </p>
            </div>
        </div>

        <div class="login-security">
            🔒 Akses dilindungi dengan autentikasi akun.
        </div>

        <div class="login-footer">
            © {{ date('Y') }} KursusKu · Platform Pendaftaran Kursus
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';

                passwordInput.type = isPassword ? 'text' : 'password';

                togglePassword.textContent = isPassword
                    ? 'Sembunyikan'
                    : 'Lihat';
            });
        }
    });
</script>
@endpush
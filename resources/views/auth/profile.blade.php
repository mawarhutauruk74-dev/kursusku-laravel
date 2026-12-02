@extends('layouts.app')

@section('title', 'Profil Saya - KursusKu')

@section('content')

@php
    $user = Auth::user();
@endphp

<style>
    .profile-header {
        margin-bottom: 30px;
    }

    .profile-label {
        color: #047857;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.5px;
    }

    .profile-title {
        color: #1f2937;
        font-weight: 800;
        font-size: 28px;
        margin-top: 5px;
    }

    .profile-subtitle {
        color: #6b7280;
        font-size: 13px;
    }

    .profile-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(31, 41, 55, 0.05);
    }

    .profile-card-body {
        padding: 28px;
    }

    .profile-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #ecfdf5;
        color: #047857;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 800;
    }

    .profile-section-title {
        color: #1f2937;
        font-weight: 700;
        font-size: 18px;
        margin-bottom: 5px;
    }

    .profile-muted {
        color: #9ca3af;
        font-size: 12px;
    }

    .profile-field {
        margin-bottom: 23px;
    }

    .profile-field label {
        display: block;
        color: #374151;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .profile-value {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 9px;
        padding: 13px 15px;
        color: #4b5563;
        font-size: 13px;
        min-height: 45px;
        overflow-wrap: anywhere;
    }

    .profile-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    .profile-info-row:last-child {
        margin-bottom: 0;
    }

    .profile-info-label {
        color: #6b7280;
    }

    .profile-info-value {
        color: #374151;
        font-weight: 700;
        text-align: right;
    }

    .profile-badge {
        background: #d1fae5;
        color: #047857;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .profile-security-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ecfdf5;
        color: #047857;
        border-radius: 10px;
        font-size: 20px;
    }

    .profile-logout {
        width: 100%;
        padding: 12px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
    }

    @media (max-width: 576px) {
        .profile-card-body {
            padding: 20px;
        }

        .profile-title {
            font-size: 24px;
        }
    }
</style>

<div class="container py-5">

    {{-- HEADER --}}
    <div class="profile-header d-flex justify-content-between
                align-items-center flex-wrap gap-3">

        <div>
            <span class="profile-label">MY PROFILE</span>

            <h2 class="profile-title">
                Profil Saya
            </h2>

            <p class="profile-subtitle mb-0">
                Informasi identitas dan akses akun KursusKu Anda.
            </p>
        </div>

        <a href="{{ route('home') }}"
           class="btn btn-outline-secondary">
            Kembali ke Beranda
        </a>

    </div>

    <div class="row g-4">

        {{-- IDENTITAS PENGGUNA --}}
        <div class="col-lg-7">

            <div class="profile-card h-100">
                <div class="profile-card-body">

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <div class="profile-avatar">
                            {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                        </div>

                        <div>
                            <h5 class="profile-section-title mb-1">
                                Identitas Pengguna
                            </h5>

                            <p class="profile-muted mb-0">
                                Informasi akun yang terdaftar di KursusKu.
                            </p>
                        </div>

                    </div>

                    <div class="profile-field">
                        <label>Nama Lengkap</label>

                        <div class="profile-value">
                            {{ $user->name ?? '-' }}
                        </div>
                    </div>

                    <div class="profile-field">
                        <label>Email Login</label>

                        <div class="profile-value">
                            {{ $user->email ?? '-' }}
                        </div>
                    </div>

                    <div class="profile-field mb-0">
                        <label>ID Pengguna</label>

                        <div class="profile-value">
                            {{ $user->id }}
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- INFORMASI AKUN DAN KEAMANAN --}}
        <div class="col-lg-5">

            {{-- INFORMASI AKSES --}}
            <div class="profile-card mb-4">

                <div class="profile-card-body">

                    <span class="profile-label">
                        ACCOUNT ACCESS
                    </span>

                    <h5 class="profile-section-title mt-2 mb-4">
                        Informasi Akun
                    </h5>

                    <div class="profile-info-row">

                        <span class="profile-info-label">
                            ID Pengguna
                        </span>

                        <span class="profile-info-value">
                            #{{ $user->id }}
                        </span>

                    </div>

                    <div class="profile-info-row">

                        <span class="profile-info-label">
                            Status
                        </span>

                        <span class="profile-badge">
                            Aktif
                        </span>

                    </div>

                    <div class="profile-info-row">

                        <span class="profile-info-label">
                            Terdaftar Sejak
                        </span>

                        <span class="profile-info-value">
                            {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                        </span>

                    </div>

                </div>

            </div>

            {{-- KEAMANAN AKUN --}}
            <div class="profile-card">

                <div class="profile-card-body">

                    <span class="profile-label">
                        SECURITY
                    </span>

                    <h5 class="profile-section-title mt-2 mb-3">
                        Keamanan Akun
                    </h5>

                    <div class="d-flex align-items-center gap-3 mb-3">

                        <div class="profile-security-icon">
                            🔒
                        </div>

                        <div>
                            <div class="fw-bold" style="font-size: 13px;">
                                Akun Anda Terlindungi
                            </div>

                            <p class="profile-muted mb-0">
                                Jangan bagikan password kepada orang lain.
                            </p>
                        </div>

                    </div>

                    <hr>

                    <p class="text-muted" style="font-size: 12px;">
                        Pastikan Anda keluar dari akun setelah selesai
                        menggunakan KursusKu, terutama pada perangkat umum.
                    </p>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                                class="btn btn-danger profile-logout">
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
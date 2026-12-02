@extends('layouts.app')

@section('title', 'Pendaftaran Kursus')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 text-center pt-4">
                <h3 class="fw-semibold text-primary mb-2">
                    Form Pendaftaran Kursus
                </h3>
                <p class="text-muted mb-2">
                    Silakan isi data diri untuk mendaftar kursus.
                </p>
            </div>

            <div class="card-body p-4 p-md-5">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Pendaftaran gagal!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('registration.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">
                            Nama Lengkap
                        </label>
                        <input type="text"
                               class="form-control"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Masukkan nama lengkap"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">
                            Email
                        </label>
                        <input type="email"
                               class="form-control"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Masukkan email"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">
                            Nomor Telepon
                        </label>
                        <input type="text"
                               class="form-control"
                               id="phone"
                               name="phone"
                               value="{{ old('phone') }}"
                               placeholder="Masukkan nomor telepon">
                    </div>

                    <div class="mb-3">
                        <label for="course_id" class="form-label">
                            Pilih Kursus
                        </label>
                        <select class="form-select"
                                id="course_id"
                                name="course_id"
                                required>
                            <option value="">-- Pilih Kursus --</option>

                            @forelse ($courses as $course)
                                <option value="{{ $course->id }}"
                                    {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @empty
                                <option value="" disabled>
                                    Belum ada kursus yang dibuka
                                </option>
                            @endforelse
                        </select>

                        @if ($courses->isEmpty())
                            <small class="text-danger">
                                Saat ini belum tersedia kursus yang dibuka.
                            </small>
                        @endif
                    </div>

                    <div class="mb-4">
                        <label for="photo" class="form-label">
                            Foto Peserta (Opsional)
                        </label>
                        <input type="file"
                               class="form-control"
                               id="photo"
                               name="photo"
                               accept=".jpg,.jpeg,.png,.webp">

                        <small class="text-muted">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </small>
                    </div>

                    <div class="d-grid">
                        <button type="submit"
                                class="btn btn-primary py-2"
                                {{ $courses->isEmpty() ? 'disabled' : '' }}>
                            Daftar Sekarang
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <a href="{{ route('login') }}"
                       class="text-decoration-none">
                        Login Admin / Operator
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
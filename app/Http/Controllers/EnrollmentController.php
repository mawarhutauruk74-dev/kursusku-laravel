<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EnrollmentController extends Controller
{
    // MENAMPILKAN DATA PENDAFTARAN
    public function index(): View
    {
        $enrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->paginate(10);

        return view('enrollments.index', compact('enrollments'));
    }

    // FORM PENDAFTARAN INTERNAL
    public function create(): View
    {
        $participants = Participant::orderBy('name')->get();

        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('enrollments.create', compact(
            'participants',
            'courses'
        ));
    }

    // MENYIMPAN PENDAFTARAN INTERNAL
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'participant_id' => [
                'required',
                'exists:participants,id',
            ],
            'course_id' => [
                'required',
                Rule::exists('courses', 'id')
                    ->where('status', 'open'),
            ],
        ]);

        $duplicate = Enrollment::where(
            'participant_id',
            $validated['participant_id']
        )
            ->where('course_id', $validated['course_id'])
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'course_id' => 'Peserta sudah terdaftar pada kursus tersebut.',
            ]);
        }

        Enrollment::create([
            'participant_id' => $validated['participant_id'],
            'course_id' => $validated['course_id'],
            'enrollment_date' => now()->toDateString(),
            'status' => 'registered',
        ]);

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Pendaftaran berhasil disimpan!');
    }

    // MENAMPILKAN FORM PENDAFTARAN PUBLIK
    public function showPublicRegistration(): View
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view(
            'enrollments.public-registration',
            compact('courses')
        );
    }

    // MENYIMPAN PENDAFTARAN PUBLIK
    public function storePublicRegistration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],

            'course_id' => [
                'required',
                Rule::exists('courses', 'id')
                    ->where('status', 'open'),
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'name.required' => 'Nama peserta wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'course_id.required' => 'Kursus wajib dipilih.',
            'course_id.exists' => 'Kursus tidak tersedia atau sudah ditutup.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $email = strtolower(trim($validated['email']));

        // CARI PESERTA BERDASARKAN EMAIL
        $existingParticipant = Participant::where('email', $email)->first();

        // CEK PENDAFTARAN GANDA
        if (
            $existingParticipant &&
            $existingParticipant->enrollments()
                ->where('course_id', $validated['course_id'])
                ->exists()
        ) {
            throw ValidationException::withMessages([
                'email' => 'Email ini sudah terdaftar pada kursus tersebut.',
            ]);
        }

        // SIMPAN FOTO BARU
        $newPhotoPath = null;

        if ($request->hasFile('photo')) {
            $newPhotoPath = $request->file('photo')
                ->store('participants', 'public');
        }

        $oldPhotoPath = null;

        try {

            DB::transaction(function () use (
                $validated,
                $email,
                $existingParticipant,
                $newPhotoPath,
                &$oldPhotoPath
            ) {

                // JIKA PESERTA SUDAH ADA
                if ($existingParticipant) {

                    $participant = Participant::findOrFail(
                        $existingParticipant->id
                    );

                    $dataPeserta = [
                        'name' => $validated['name'],
                        'phone' => $validated['phone'] ?? null,
                    ];

                    // GANTI FOTO JIKA ADA FOTO BARU
                    if ($newPhotoPath !== null) {
                        $oldPhotoPath = $participant->photo_path;
                        $dataPeserta['photo_path'] = $newPhotoPath;
                    }

                    $participant->update($dataPeserta);

                } else {

                    // BUAT PESERTA BARU
                    $participant = Participant::create([
                        'name' => $validated['name'],
                        'email' => $email,
                        'phone' => $validated['phone'] ?? null,
                        'photo_path' => $newPhotoPath,
                    ]);
                }

                // SIMPAN PENDAFTARAN
                Enrollment::create([
                    'participant_id' => $participant->id,
                    'course_id' => $validated['course_id'],
                    'enrollment_date' => now()->toDateString(),
                    'status' => 'registered',
                ]);

            });

        } catch (\Throwable $e) {

            // HAPUS FOTO BARU JIKA TRANSAKSI GAGAL
            if ($newPhotoPath !== null) {
                Storage::disk('public')->delete($newPhotoPath);
            }

            throw $e;
        }

        // HAPUS FOTO LAMA SETELAH FOTO BARU BERHASIL DISIMPAN
        if ($oldPhotoPath && $newPhotoPath) {
            Storage::disk('public')->delete($oldPhotoPath);
        }

        return redirect()
            ->route('registration')
            ->with(
                'success',
                'Pendaftaran berhasil! Terima kasih sudah mendaftar.'
            );
    }

    // HAPUS PESERTA - KHUSUS ADMIN
    public function destroyParticipant(
        Participant $participant
    ): RedirectResponse {

        $namaPeserta = $participant->name;
        $photoPath = $participant->photo_path;

        $participant->delete();

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()
            ->route('enrollments.index')
            ->with(
                'success',
                "Peserta {$namaPeserta} berhasil dihapus."
            );
    }
}
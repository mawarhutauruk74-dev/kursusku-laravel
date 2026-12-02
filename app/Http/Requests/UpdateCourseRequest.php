<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('courses', 'code')->ignore($course),
            ],
            'name' => 'required|string|min:3|max:120',
            'description' => 'nullable|string',
            'fee' => 'required|integer|min:0',
            'quota' => 'required|integer|min:1|max:500',
            'start_date' => 'required|date',
            'status' => 'required|string|in:draft,open,closed',
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Kode kursus wajib diisi.',
            'code.unique' => 'Kode kursus sudah digunakan oleh kursus lain.',
            'code.max' => 'Kode kursus maksimal 20 karakter.',
            'name.required' => 'Nama kursus wajib diisi.',
            'name.min' => 'Nama kursus minimal 3 karakter.',
            'name.max' => 'Nama kursus maksimal 120 karakter.',
            'fee.required' => 'Biaya kursus wajib diisi.',
            'fee.integer' => 'Biaya kursus harus berupa angka.',
            'fee.min' => 'Biaya kursus tidak boleh negatif.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka.',
            'quota.min' => 'Kuota minimal 1 peserta.',
            'quota.max' => 'Kuota maksimal 500 peserta.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'status.required' => 'Status kursus wajib dipilih.',
            'status.in' => 'Status kursus tidak valid.',
        ];
    }
}
<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdmissionPathRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize checkbox value before validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $admissionPath = $this->route('admission_path');

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('admission_paths', 'name')->ignore($admissionPath),
            ],
            'description' => ['required', 'string'],
            'requirements' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'quota' => ['required', 'integer', 'min:1', 'max:10000'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * Get custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama jalur seleksi wajib diisi.',
            'name.max' => 'Nama jalur seleksi maksimal 100 karakter.',
            'name.unique' => 'Nama jalur seleksi sudah digunakan.',
            'description.required' => 'Deskripsi jalur seleksi wajib diisi.',
            'requirements.required' => 'Syarat pendaftaran wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.date' => 'Format tanggal mulai tidak valid.',
            'end_date.required' => 'Tanggal selesai wajib diisi.',
            'end_date.date' => 'Format tanggal selesai tidak valid.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa bilangan bulat.',
            'quota.min' => 'Kuota minimal 1 kursi.',
            'quota.max' => 'Kuota maksimal 10.000 kursi.',
            'is_active.boolean' => 'Status aktif tidak valid.',
        ];
    }
}

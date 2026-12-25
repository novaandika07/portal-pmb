<?php

namespace App\Http\Requests;

use App\Models\Inquiry;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InquiryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $studyPrograms = array_column(config('pmb.study_programs', []), 'name');

        return [
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'school_origin' => ['required', 'string', 'max:150'],
            'study_program' => ['required', 'string', Rule::in($studyPrograms)],
            'admission_path_id' => ['required', 'integer', Rule::exists('admission_paths', 'id')],
            'message' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'string', Rule::in(Inquiry::STATUSES)],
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
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 3 karakter.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid (mis. nama@email.com).',
            'email.max' => 'Alamat email maksimal 150 karakter.',
            'phone.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'phone.regex' => 'Format nomor HP harus diawali 08, 628, atau +628 (9–14 digit setelah kode).',
            'school_origin.required' => 'Asal sekolah wajib diisi.',
            'school_origin.max' => 'Asal sekolah maksimal 150 karakter.',
            'study_program.required' => 'Silakan pilih program studi tujuan.',
            'study_program.in' => 'Program studi yang dipilih tidak tersedia.',
            'admission_path_id.required' => 'Silakan pilih jalur seleksi masuk.',
            'admission_path_id.integer' => 'Jalur seleksi tidak valid.',
            'admission_path_id.exists' => 'Jalur seleksi yang dipilih tidak ditemukan.',
            'message.max' => 'Pesan atau pertanyaan maksimal 500 karakter.',
            'status.required' => 'Status peminat wajib dipilih.',
            'status.in' => 'Status peminat harus baru, dihubungi, atau selesai.',
        ];
    }
}

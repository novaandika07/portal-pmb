<?php

namespace Database\Seeders;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    /**
     * Seed sample prospective student inquiries.
     */
    public function run(): void
    {
        $paths = AdmissionPath::query()->pluck('id', 'name');
        $programs = array_column(config('pmb.study_programs', []), 'name');

        if ($paths->isEmpty() || $programs === []) {
            $this->command?->warn('InquirySeeder dilewati: data jalur seleksi atau program studi belum tersedia.');

            return;
        }

        $fallbackPathId = $paths->first();
        $programAt = fn (int $index): string => $programs[$index % count($programs)];

        $inquiries = [
            [
                'admission_path_id' => $paths->get('Jalur Prestasi', $fallbackPathId),
                'name' => 'Aisyah Putri Pratama',
                'email' => 'aisyah.pratama@example.com',
                'phone' => '081234567890',
                'school_origin' => 'SMAN 1 Makassar',
                'study_program' => $programAt(0),
                'message' => 'Saya ingin menanyakan ketentuan sertifikat prestasi tingkat provinsi.',
                'status' => Inquiry::STATUS_NEW,
            ],
            [
                'admission_path_id' => $paths->get('Jalur Reguler Gelombang 1', $fallbackPathId),
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone' => '082198765432',
                'school_origin' => 'SMKN 2 Makassar',
                'study_program' => $programAt(1),
                'message' => 'Apakah jadwal tes potensi akademik dilaksanakan secara luring?',
                'status' => Inquiry::STATUS_CONTACTED,
            ],
            [
                'admission_path_id' => $paths->get('Jalur Reguler Gelombang 1', $fallbackPathId),
                'name' => 'Citra Maharani',
                'email' => 'citra.maharani@example.com',
                'phone' => '+6285211223344',
                'school_origin' => 'SMA Negeri 5 Gowa',
                'study_program' => $programAt(3),
                'message' => null,
                'status' => Inquiry::STATUS_DONE,
            ],
            [
                'admission_path_id' => $paths->get('Jalur Prestasi', $fallbackPathId),
                'name' => 'Dimas Aditya',
                'email' => 'dimas.aditya@example.com',
                'phone' => '6281399887766',
                'school_origin' => 'MAN 1 Parepare',
                'study_program' => $programAt(5),
                'message' => 'Mohon informasi rincian kuota untuk program D3.',
                'status' => Inquiry::STATUS_NEW,
            ],
        ];

        foreach ($inquiries as $inquiry) {
            Inquiry::firstOrCreate(
                [
                    'admission_path_id' => $inquiry['admission_path_id'],
                    'email' => $inquiry['email'],
                ],
                $inquiry,
            );
        }
    }
}

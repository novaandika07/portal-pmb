<?php

namespace Database\Seeders;

use App\Models\AdmissionPath;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AdmissionPathSeeder extends Seeder
{
    /**
     * Seed sample admission paths covering open, upcoming, closed, and inactive states.
     */
    public function run(): void
    {
        $today = Carbon::today(config('app.timezone'));

        $paths = [
            [
                'name' => 'Jalur Prestasi',
                'description' => 'Seleksi tanpa tes bagi calon mahasiswa dengan prestasi akademik maupun non-akademik tingkat kabupaten hingga nasional.',
                'requirements' => "Fotokopi rapor semester 1–5\nSertifikat prestasi (jika ada)\nSurat rekomendasi sekolah",
                'start_date' => $today->copy()->subDays(14)->toDateString(),
                'end_date' => $today->copy()->addDays(30)->toDateString(),
                'quota' => 100,
                'is_active' => true,
            ],
            [
                'name' => 'Jalur Reguler Gelombang 1',
                'description' => 'Penerimaan gelombang pertama untuk seluruh program studi melalui seleksi berkas dan tes potensi akademik.',
                'requirements' => "Ijazah atau surat keterangan lulus\nPas foto terbaru\nKartu identitas (KTP/Kartu Pelajar)",
                'start_date' => $today->copy()->subDays(7)->toDateString(),
                'end_date' => $today->copy()->addDays(45)->toDateString(),
                'quota' => 250,
                'is_active' => true,
            ],
            [
                'name' => 'Jalur Reguler Gelombang 2',
                'description' => 'Penerimaan gelombang kedua setelah penutupan gelombang pertama sesuai sisa kuota program studi.',
                'requirements' => "Ijazah atau surat keterangan lulus\nPas foto terbaru\nKartu identitas (KTP/Kartu Pelajar)",
                'start_date' => $today->copy()->addDays(46)->toDateString(),
                'end_date' => $today->copy()->addDays(90)->toDateString(),
                'quota' => 150,
                'is_active' => true,
            ],
            [
                'name' => 'Jalur Beasiswa Unggulan',
                'description' => 'Program beasiswa penuh bagi lulusan terbaik dengan komitmen kontribusi akademik dan pengabdian masyarakat.',
                'requirements' => "Nilai rata-rata rapor minimal 85\nEsai motivasi maksimal 500 kata\nSurat rekomendasi kepala sekolah",
                'start_date' => $today->copy()->subDays(60)->toDateString(),
                'end_date' => $today->copy()->subDays(15)->toDateString(),
                'quota' => 40,
                'is_active' => true,
            ],
            [
                'name' => 'Jalur Kelas Khusus',
                'description' => 'Jalur penerimaan non-aktif sebagai contoh data yang disembunyikan dari halaman publik.',
                'requirements' => "Ijazah SMA/SMK sederajat\nSurat keterangan bekerja",
                'start_date' => $today->copy()->subDays(10)->toDateString(),
                'end_date' => $today->copy()->addDays(20)->toDateString(),
                'quota' => 50,
                'is_active' => false,
            ],
        ];

        foreach ($paths as $path) {
            AdmissionPath::updateOrCreate(
                ['name' => $path['name']],
                $path,
            );
        }
    }
}

<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdmissionPathsPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        Carbon::setTestNow(Carbon::create(2026, 12, 25, 10, 0, 0, 'Asia/Makassar'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_empty_state_message_is_shown_when_no_active_paths_exist(): void
    {
        $response = $this->get('/jalur-seleksi');

        $response->assertOk();
        $response->assertSee('Belum ada jalur seleksi');
        $response->assertSee('Nova Institut Technology');
    }

    public function test_page_displays_only_active_paths_with_correct_statuses_and_dropdown_options(): void
    {
        $open = AdmissionPath::create([
            'name' => 'Jalur Prestasi',
            'description' => 'Seleksi berbasis rapor dan prestasi.',
            'requirements' => "Rapor semester 1-5\nSertifikat lomba",
            'start_date' => '2026-12-25',
            'end_date' => '2027-01-15',
            'quota' => 100,
            'is_active' => true,
        ]);

        $upcoming = AdmissionPath::create([
            'name' => 'Jalur Reguler',
            'description' => 'Penerimaan gelombang berikutnya.',
            'requirements' => 'Ijazah SMA/SMK',
            'start_date' => '2027-01-01',
            'end_date' => '2027-02-01',
            'quota' => 200,
            'is_active' => true,
        ]);

        $closed = AdmissionPath::create([
            'name' => 'Jalur Ditutup',
            'description' => 'Sudah lewat batas waktu.',
            'requirements' => 'Kartu identitas',
            'start_date' => '2026-11-01',
            'end_date' => '2026-12-24',
            'quota' => 50,
            'is_active' => true,
        ]);

        $inactive = AdmissionPath::create([
            'name' => 'Jalur Disembunyikan',
            'description' => 'Tidak aktif.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => 25,
            'is_active' => false,
        ]);

        $response = $this->get('/jalur-seleksi');

        $response->assertOk();
        $response->assertSee($open->name);
        $response->assertSee($upcoming->name);
        $response->assertSee($closed->name);
        $response->assertDontSee($inactive->name);

        $response->assertSee('Dibuka');
        $response->assertSee('Segera');
        $response->assertSee('Ditutup');
        $response->assertSee('Rapor semester 1-5');
        $response->assertSee('Sertifikat lomba');

        $response->assertSee('<option value="'.$open->id.'"', false);
        $response->assertSee('<option value="'.$upcoming->id.'"', false);
        $response->assertDontSee('<option value="'.$closed->id.'"', false);
        $response->assertDontSee('<option value="'.$inactive->id.'"', false);
    }

    public function test_valid_inquiry_is_stored_with_default_new_status_and_ignores_submitted_status(): void
    {
        $path = AdmissionPath::create([
            'name' => 'Jalur Prestasi',
            'description' => 'Seleksi prestasi.',
            'requirements' => 'Rapor',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => 100,
            'is_active' => true,
        ]);

        $program = config('pmb.study_programs.0.name');

        $response = $this->post('/jalur-seleksi', [
            'name' => 'Raka Pratama',
            'email' => 'raka@example.com',
            'phone' => '+6281234567890',
            'school_origin' => 'SMAN 1 Tangerang Selatan',
            'study_program' => $program,
            'admission_path_id' => $path->id,
            'message' => 'Mohon info jadwal wawancara.',
            'status' => Inquiry::STATUS_DONE,
        ]);

        $response->assertRedirect(route('admission-paths.index').'#form-minat');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Raka Pratama',
            'email' => 'raka@example.com',
            'phone' => '+6281234567890',
            'school_origin' => 'SMAN 1 Tangerang Selatan',
            'study_program' => $program,
            'admission_path_id' => $path->id,
            'message' => 'Mohon info jadwal wawancara.',
            'status' => Inquiry::STATUS_NEW,
        ]);
    }

    public function test_invalid_inquiry_fields_are_rejected_with_indonesian_errors(): void
    {
        $response = $this->from('/jalur-seleksi')->post('/jalur-seleksi', [
            'name' => 'Al',
            'email' => 'bukan-email',
            'phone' => '0215551234',
            'school_origin' => '',
            'study_program' => 'Prodi Tidak Ada',
            'admission_path_id' => 99999,
            'message' => str_repeat('a', 501),
        ]);

        $response->assertRedirect('/jalur-seleksi#form-minat');
        $response->assertSessionHasErrors([
            'name',
            'email',
            'phone',
            'school_origin',
            'study_program',
            'admission_path_id',
            'message',
        ]);
        $response->assertSessionHasInput('name', 'Al');
        $response->assertSessionHasInput('email', 'bukan-email');
        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_closed_and_inactive_admission_paths_are_rejected_on_submission(): void
    {
        $closed = AdmissionPath::create([
            'name' => 'Jalur Sudah Tutup',
            'description' => 'Ditutup.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-11-01',
            'end_date' => '2026-12-24',
            'quota' => 10,
            'is_active' => true,
        ]);

        $inactive = AdmissionPath::create([
            'name' => 'Jalur Tidak Aktif',
            'description' => 'Nonaktif.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => 10,
            'is_active' => false,
        ]);

        $payload = [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '081234567890',
            'school_origin' => 'SMAN 2 Contoh',
            'study_program' => config('pmb.study_programs.0.name'),
        ];

        $this->post('/jalur-seleksi', [...$payload, 'admission_path_id' => $closed->id])
            ->assertSessionHasErrors('admission_path_id');

        $this->post('/jalur-seleksi', [...$payload, 'admission_path_id' => $inactive->id])
            ->assertSessionHasErrors('admission_path_id');

        $this->assertDatabaseCount('inquiries', 0);
    }

    public function test_sixth_inquiry_submission_within_one_minute_is_throttled(): void
    {
        $path = AdmissionPath::create([
            'name' => 'Jalur Throttle',
            'description' => 'Uji throttle.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => 50,
            'is_active' => true,
        ]);

        $payload = [
            'name' => 'Calon Uji',
            'email' => 'calon@example.com',
            'phone' => '081234567890',
            'school_origin' => 'SMAN 1 Uji',
            'study_program' => config('pmb.study_programs.0.name'),
            'admission_path_id' => $path->id,
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->post('/jalur-seleksi', $payload)->assertRedirect();
        }

        $this->post('/jalur-seleksi', $payload)->assertStatus(429);
        $this->assertDatabaseCount('inquiries', 5);
    }
}

<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdmissionDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_admission_path_and_inquiry_relationships_and_casts(): void
    {
        $path = AdmissionPath::create([
            'name' => 'Jalur Test',
            'description' => 'Deskripsi jalur test.',
            'requirements' => 'Syarat jalur test.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => '120',
            'is_active' => 1,
        ]);

        $this->assertInstanceOf(Carbon::class, $path->start_date);
        $this->assertInstanceOf(Carbon::class, $path->end_date);
        $this->assertSame(120, $path->quota);
        $this->assertTrue($path->is_active);

        $inquiry = $path->inquiries()->create([
            'name' => 'Calon Mahasiswa',
            'email' => 'calon@example.com',
            'phone' => '081234567890',
            'school_origin' => 'SMAN 1 Contoh',
            'study_program' => config('pmb.study_programs.0.name'),
        ]);

        $this->assertSame(Inquiry::STATUS_NEW, $inquiry->status);
        $this->assertSame($path->id, $inquiry->admissionPath->id);
        $this->assertCount(1, $path->fresh()->inquiries);
    }

    public function test_admission_path_cannot_be_deleted_when_it_has_inquiries(): void
    {
        $path = AdmissionPath::create([
            'name' => 'Jalur Terkunci',
            'description' => 'Deskripsi.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => 50,
            'is_active' => true,
        ]);

        Inquiry::create([
            'admission_path_id' => $path->id,
            'name' => 'Peminat Satu',
            'email' => 'peminat@example.com',
            'phone' => '081234567891',
            'school_origin' => 'SMA Contoh',
            'study_program' => config('pmb.study_programs.0.name'),
        ]);

        $this->expectException(QueryException::class);
        $path->delete();
    }

    public function test_admission_path_status_and_scopes_follow_app_timezone(): void
    {
        $this->assertSame('Asia/Makassar', config('app.timezone'));

        Carbon::setTestNow(Carbon::create(2026, 12, 25, 10, 0, 0, 'Asia/Makassar'));

        $open = AdmissionPath::create([
            'name' => 'Jalur Dibuka',
            'description' => 'Aktif dan sedang berlangsung.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-25',
            'end_date' => '2026-12-25',
            'quota' => 10,
            'is_active' => true,
        ]);

        $upcoming = AdmissionPath::create([
            'name' => 'Jalur Segera',
            'description' => 'Belum dimulai.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-26',
            'end_date' => '2027-01-10',
            'quota' => 20,
            'is_active' => true,
        ]);

        $closed = AdmissionPath::create([
            'name' => 'Jalur Ditutup',
            'description' => 'Sudah lewat.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-24',
            'quota' => 30,
            'is_active' => true,
        ]);

        $inactive = AdmissionPath::create([
            'name' => 'Jalur Nonaktif',
            'description' => 'Disembunyikan.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-10',
            'quota' => 40,
            'is_active' => false,
        ]);

        $this->assertSame(AdmissionPath::STATUS_OPEN, $open->status);
        $this->assertSame(AdmissionPath::STATUS_UPCOMING, $upcoming->status);
        $this->assertSame(AdmissionPath::STATUS_CLOSED, $closed->status);

        $activeNames = AdmissionPath::active()->pluck('name')->all();
        $this->assertNotContains($inactive->name, $activeNames);
        $this->assertCount(3, $activeNames);

        $openNames = AdmissionPath::openPaths()->pluck('name')->all();
        $this->assertEqualsCanonicalizing([$open->name, $upcoming->name], $openNames);

        Carbon::setTestNow();
    }

    public function test_config_pmb_contains_valid_study_programs(): void
    {
        $programs = config('pmb.study_programs');

        $this->assertIsArray($programs);
        $this->assertNotEmpty($programs);

        foreach ($programs as $program) {
            $this->assertArrayHasKey('name', $program);
            $this->assertArrayHasKey('level', $program);
            $this->assertArrayHasKey('description', $program);
        }
    }

    public function test_database_seeder_is_idempotent_and_uses_configured_admin_credentials(): void
    {
        config([
            'pmb.admin.name' => 'Admin Uji',
            'pmb.admin.email' => 'admin@example.com',
            'pmb.admin.password' => 'secret-test-password',
        ]);

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('admission_paths', 5);
        $this->assertDatabaseCount('inquiries', 4);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('Admin Uji', $admin->name);
        $this->assertTrue(Hash::check('secret-test-password', $admin->password));
    }

    public function test_admin_seeder_skips_when_env_credentials_are_missing(): void
    {
        config([
            'pmb.admin.email' => null,
            'pmb.admin.password' => null,
        ]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('admission_paths', 5);
        $this->assertDatabaseCount('inquiries', 4);
    }
}

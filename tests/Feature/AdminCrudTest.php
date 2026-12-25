<?php

namespace Tests\Feature;

use App\Models\AdmissionPath;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        $this->admin = User::factory()->create();
    }

    public function test_guest_cannot_access_any_admin_crud_endpoint(): void
    {
        $path = AdmissionPath::create([
            'name' => 'Jalur Awal',
            'description' => 'Deskripsi.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => 50,
            'is_active' => true,
        ]);

        $this->get('/admin/admission-paths')->assertRedirect('/login');
        $this->get('/admin/admission-paths/create')->assertRedirect('/login');
        $this->get("/admin/admission-paths/{$path->id}")->assertRedirect('/login');
        $this->get("/admin/admission-paths/{$path->id}/edit")->assertRedirect('/login');
        $this->get('/admin/inquiries')->assertRedirect('/login');
        $this->get('/admin/inquiries/create')->assertRedirect('/login');
    }

    public function test_admin_can_crud_admission_paths_and_pagination_works(): void
    {
        $this->actingAs($this->admin);

        // Create
        $this->post('/admin/admission-paths', [
            'name' => 'Jalur Prestasi Nasional',
            'description' => 'Deskripsi jalur.',
            'requirements' => "Rapor 1-5\nSertifikat",
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => 150,
            'is_active' => '1',
        ])
            ->assertRedirect(route('admin.admission-paths.index'))
            ->assertSessionHas('success');

        $path = AdmissionPath::where('name', 'Jalur Prestasi Nasional')->firstOrFail();

        // Index & Show & Edit views render with confirm delete modal
        $this->get('/admin/admission-paths')
            ->assertOk()
            ->assertSee('Jalur Prestasi Nasional')
            ->assertSee('confirm-delete-title', false);

        $this->get("/admin/admission-paths/{$path->id}")
            ->assertOk()
            ->assertSee('Jalur Prestasi Nasional')
            ->assertSee('Sertifikat')
            ->assertSee('0 Peminat');

        $this->get("/admin/admission-paths/{$path->id}/edit")
            ->assertOk()
            ->assertSee('value="2026-12-20"', false);

        // Update (unchecked is_active -> false)
        $this->put("/admin/admission-paths/{$path->id}", [
            'name' => 'Jalur Prestasi Diperbarui',
            'description' => 'Deskripsi baru.',
            'requirements' => 'Syarat baru.',
            'start_date' => '2026-12-21',
            'end_date' => '2027-01-25',
            'quota' => 175,
        ])
            ->assertRedirect(route('admin.admission-paths.index'))
            ->assertSessionHas('success');

        $path->refresh();
        $this->assertSame('Jalur Prestasi Diperbarui', $path->name);
        $this->assertSame(175, $path->quota);
        $this->assertFalse($path->is_active);

        // Public page no longer displays deactivated path
        $this->get('/jalur-seleksi')->assertOk()->assertDontSee('Jalur Prestasi Diperbarui');

        // Delete succeeds when no inquiries exist
        $this->delete("/admin/admission-paths/{$path->id}")
            ->assertRedirect(route('admin.admission-paths.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('admission_paths', ['id' => $path->id]);
    }

    public function test_admission_path_validation_rejects_end_date_before_start_date_and_duplicate_name(): void
    {
        $this->actingAs($this->admin);

        AdmissionPath::create([
            'name' => 'Jalur Unik',
            'description' => 'Deskripsi.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => 50,
            'is_active' => true,
        ]);

        $this->post('/admin/admission-paths', [
            'name' => 'Jalur Unik',
            'description' => 'Deskripsi.',
            'requirements' => 'Syarat.',
            'start_date' => '2027-01-20',
            'end_date' => '2027-01-10',
            'quota' => 0,
            'is_active' => '1',
        ])->assertSessionHasErrors(['name', 'end_date', 'quota']);
    }

    public function test_deleting_admission_path_with_inquiries_is_blocked_without_500_error(): void
    {
        $this->actingAs($this->admin);

        $path = AdmissionPath::create([
            'name' => 'Jalur Ada Peminat',
            'description' => 'Deskripsi.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => 50,
            'is_active' => true,
        ]);

        Inquiry::create([
            'admission_path_id' => $path->id,
            'name' => 'Calon Satu',
            'email' => 'calon@example.com',
            'phone' => '081234567890',
            'school_origin' => 'SMAN 1 Uji',
            'study_program' => config('pmb.study_programs.0.name'),
            'status' => Inquiry::STATUS_NEW,
        ]);

        $this->delete("/admin/admission-paths/{$path->id}")
            ->assertRedirect(route('admin.admission-paths.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('admission_paths', ['id' => $path->id]);
    }

    public function test_admin_can_crud_search_and_filter_inquiries(): void
    {
        $this->actingAs($this->admin);

        $path = AdmissionPath::create([
            'name' => 'Jalur Prestasi',
            'description' => 'Deskripsi.',
            'requirements' => 'Syarat.',
            'start_date' => '2026-12-20',
            'end_date' => '2027-01-20',
            'quota' => 100,
            'is_active' => true,
        ]);

        $program = config('pmb.study_programs.0.name');

        // Create
        $this->post('/admin/inquiries', [
            'name' => 'Aisyah Putri',
            'email' => 'aisyah@example.com',
            'phone' => '081234567890',
            'school_origin' => 'SMAN 1 Makassar',
            'study_program' => $program,
            'admission_path_id' => $path->id,
            'message' => 'Pertanyaan awal.',
            'status' => Inquiry::STATUS_NEW,
        ])
            ->assertRedirect(route('admin.inquiries.index'))
            ->assertSessionHas('success');

        $inquiry = Inquiry::where('email', 'aisyah@example.com')->firstOrFail();

        Inquiry::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '082198765432',
            'school_origin' => 'SMKN 2 Makassar',
            'study_program' => $program,
            'admission_path_id' => $path->id,
            'status' => Inquiry::STATUS_CONTACTED,
        ]);

        // Search by name (case-insensitive)
        $this->get('/admin/inquiries?search=aisyah')
            ->assertOk()
            ->assertSee('Aisyah Putri')
            ->assertDontSee('Budi Santoso');

        // Search by email
        $this->get('/admin/inquiries?search=budi@example.com')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Aisyah Putri');

        // Filter by status
        $this->get('/admin/inquiries?status=dihubungi')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertDontSee('Aisyah Putri');

        // Show & Edit views
        $this->get("/admin/inquiries/{$inquiry->id}")
            ->assertOk()
            ->assertSee('Aisyah Putri')
            ->assertSee('Pertanyaan awal.');

        $this->get("/admin/inquiries/{$inquiry->id}/edit")
            ->assertOk()
            ->assertSee('value="Aisyah Putri"', false);

        // Update
        $this->put("/admin/inquiries/{$inquiry->id}", [
            'name' => 'Aisyah Putri Pratama',
            'email' => 'aisyah@example.com',
            'phone' => '081234567890',
            'school_origin' => 'SMAN 1 Makassar',
            'study_program' => $program,
            'admission_path_id' => $path->id,
            'message' => 'Sudah dihubungi via WhatsApp.',
            'status' => Inquiry::STATUS_DONE,
        ])
            ->assertRedirect(route('admin.inquiries.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'name' => 'Aisyah Putri Pratama',
            'status' => Inquiry::STATUS_DONE,
        ]);

        // Delete
        $this->delete("/admin/inquiries/{$inquiry->id}")
            ->assertRedirect(route('admin.inquiries.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('inquiries', ['id' => $inquiry->id]);
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_renders_nova_institut_technology_sections(): void
    {
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Nova Institut Technology');
        $response->assertSee('Mencetak Inovator Teknologi Masa Depan Indonesia');
        $response->assertSee('Sambutan Rektor');
        $response->assertSee('Visi &amp; Misi', false);
        $response->assertSee('Program Studi Sarjana');
        $response->assertSee('Berita Terbaru');
        $response->assertSee('Pengumuman');
        $response->assertSee('Fasilitas Unggulan Kampus');
        $response->assertSee('Siap Memulai Perjalanan Akademik di Nova Institut Technology?');
        $response->assertSee('admisi@novatech.ac.id');

        foreach (config('pmb.study_programs') as $program) {
            $response->assertSee($program['name']);
        }

        $response->assertDontSee('cdn.tailwindcss.com');
        $response->assertSee('x-data', false);
        $response->assertSee('mobile-nav-drawer', false);
    }
}

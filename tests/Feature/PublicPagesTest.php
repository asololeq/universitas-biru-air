<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Facility;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        $user = User::factory()->create();
        
        Post::factory()->create([
            'judul' => 'Pusat Riset Hidrologi Luncurkan Inovasi Air Bersih',
            'slug' => 'pusat-riset-hidrologi-luncurkan-inovasi-air-bersih',
            'kategori' => 'Berita',
            'is_published' => true,
            'published_at' => now(),
            'user_id' => $user->id
        ]);

        StudyProgram::factory()->create([
            'nama' => 'Teknik Informatika',
            'jenjang' => 'S1'
        ]);
        
        StudyProgram::factory()->create([
            'nama' => 'Magister Pengelolaan Sumber Daya Air',
            'jenjang' => 'S2'
        ]);

        Facility::factory()->create([
            'nama' => 'Perpustakaan Pusat Samudra Ilmu'
        ]);
    }

    public function test_beranda_page_renders_successfully(): void
    {
        $response = $this->get(route('public.beranda'));

        $response->assertOk();
        $response->assertSee('Universitas Biru Air');
        $response->assertSee('Berita &amp; Pengumuman Terbaru', false);
    }

    public function test_profil_page_renders_successfully(): void
    {
        $response = $this->get(route('public.profil'));

        $response->assertOk();
        $response->assertSee('Profil Universitas');
    }

    public function test_program_studi_page_renders_successfully(): void
    {
        $response = $this->get(route('public.program-studi'));

        $response->assertOk();
        $response->assertSee('Teknik Informatika');

        $filtered = $this->get(route('public.program-studi', ['jenjang' => 'S2']));
        $filtered->assertOk();
        $filtered->assertSee('Magister Pengelolaan Sumber Daya Air');
    }

    public function test_fasilitas_page_renders_successfully(): void
    {
        $response = $this->get(route('public.fasilitas'));

        $response->assertOk();
        $response->assertSee('Perpustakaan Pusat Samudra Ilmu');
    }

    public function test_berita_index_and_search_render_successfully(): void
    {
        $response = $this->get(route('public.berita.index'));

        $response->assertOk();
        $response->assertSee('Pusat Berita Universitas Biru Air');

        $search = $this->get(route('public.berita.index', ['q' => 'Hidrologi']));
        $search->assertOk();
        $search->assertSee('Pusat Riset Hidrologi');
    }

    public function test_berita_detail_renders_successfully_and_returns_404_for_missing_slug(): void
    {
        $response = $this->get(route('public.berita.show', 'pusat-riset-hidrologi-luncurkan-inovasi-air-bersih'));

        $response->assertOk();
        $response->assertSee('Berita &amp; Pengumuman Lainnya', false);

        $notFound = $this->get(route('public.berita.show', 'slug-tidak-ditemukan'));
        $notFound->assertNotFound();
    }
}

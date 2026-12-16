<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Page;
use App\Models\StudyProgram;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Testimonial;
use App\Models\SiteLink;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function beranda(): View
    {
        $heroSlides = HeroSlide::where('is_published', true)->orderBy('urutan')->get();
        
        $sambutan = [
            'nama' => 'Prof. Dr. Ir. Hendrawan Kusuma, M.Sc.',
            'jabatan' => 'Rektor Universitas Biru Air',
            'kutipan' => 'Pendidikan tinggi bukan sekadar transfer pengetahuan, melainkan ruang pembentukan karakter, integritas ilmiah, dan kepedulian nyata terhadap kelestarian bangsa.',
            'isi' => [
                'Selamat datang di portal resmi Universitas Biru Air. Sebagai institusi pendidikan tinggi yang berakar pada keunggulan riset dan inovasi berkelanjutan, kami berkomitmen menghadirkan ekosistem belajar yang inklusif, modern, dan adaptif terhadap perkembangan zaman.',
                'Melalui sinergi antara sivitas akademika, dunia usaha, dan masyarakat, Universitas Biru Air terus memperkuat perannya dalam mencetak lulusan yang kompeten secara keilmuan sekaligus peka terhadap isu sosial dan lingkungan.',
            ],
        ];

        $beritaTerbaru = Post::where('kategori', 'Berita')->where('is_published', true)->latest('published_at')->take(3)->get();
        $pengumumanTerbaru = Post::where('kategori', 'Pengumuman')->where('is_published', true)->latest('published_at')->take(3)->get();

        $programStudiUnggulan = StudyProgram::orderBy('urutan')->take(4)->get();
        $fasilitasUnggulan = Facility::orderBy('urutan')->take(3)->get();
        $testimonials = Testimonial::where('is_published', true)->orderBy('urutan')->get();

        return view('public.beranda', compact(
            'heroSlides',
            'sambutan',
            'beritaTerbaru',
            'pengumumanTerbaru',
            'programStudiUnggulan',
            'fasilitasUnggulan',
            'testimonials'
        ));
    }

    public function profil(): View
    {
        $visiMisi = Page::where('slug', 'visi-misi')->first();
        
        $profil = [
            'nama' => 'Universitas Biru Air',
            'tagline' => 'Unggul dalam Ilmu, Lestari untuk Bangsa',
            'sejarah' => [
                'Didirikan pada tahun 1984 di Surabaya, Universitas Biru Air bermula dari sekolah tinggi teknik kelautan dan pengelolaan sumber daya perairan yang berfokus pada pengembangan teknologi maritim nasional.',
                'Seiring berjalannya waktu dan meningkatnya kepercayaan masyarakat, institusi ini berkembang menjadi universitas komprehensif dengan enam fakultas dan sekolah pascasarjana yang mengintegrasikan sains, teknik, sosial-humaniora, serta kelestarian lingkungan.',
            ],
            'visi' => $visiMisi ? $visiMisi->judul : 'Menjadi universitas riset terkemuka di Asia Tenggara pada tahun 2035.',
            'misi' => $visiMisi ? explode("\n", $visiMisi->konten) : [],
            'nilai' => [
                ['judul' => 'Integritas Ilmiah', 'deskripsi' => 'Menjunjung tinggi kejujuran akademik, etika riset, dan objektivitas keilmuan.', 'icon' => 'verified'],
                ['judul' => 'Inovasi Berkelanjutan', 'deskripsi' => 'Mendorong kreativitas yang selaras dengan kelestarian ekosistem dan masa depan.', 'icon' => 'eco'],
                ['judul' => 'Kolaborasi Inklusif', 'deskripsi' => 'Membuka ruang sinergi lintas disiplin, budaya, dan kemitraan global.', 'icon' => 'groups'],
            ],
        ];

        return view('public.profil', compact('profil'));
    }

    public function programStudi(Request $request): View
    {
        $jenjangFilter = $request->query('jenjang');
        $programs = StudyProgram::query()
            ->when($jenjangFilter, fn($q) => $q->where('jenjang', $jenjangFilter))
            ->orderBy('urutan')
            ->get();

        return view('public.program-studi', [
            'programs' => $programs,
            'jenjangFilter' => $jenjangFilter,
        ]);
    }

    public function fasilitas(): View
    {
        $facilities = Facility::orderBy('urutan')->get();
        return view('public.fasilitas', compact('facilities'));
    }

    public function berita(Request $request): View
    {
        $search = $request->query('q');
        $kategori = $request->query('kategori');

        $posts = Post::where('is_published', true)
            ->when($search, fn($q) => $q->whereLike('judul', "%{$search}%"))
            ->when($kategori, fn($q) => $q->where('kategori', $kategori))
            ->latest('published_at')
            ->paginate(9);

        return view('public.berita', [
            'posts' => $posts,
            'search' => $search,
            'kategori' => $kategori,
        ]);
    }

    public function detailBerita(string $slug): View
    {
        $post = Post::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $relatedPosts = Post::where('id', '!=', $post->id)
            ->where('kategori', $post->kategori)
            ->where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.detail-berita', compact('post', 'relatedPosts'));
    }
}

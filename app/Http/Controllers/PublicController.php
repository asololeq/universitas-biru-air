<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function beranda(): View
    {
        $heroSlides = [
            [
                'badge' => 'Kampus Maritim & Teknologi Berkelanjutan',
                'title' => 'Mencetak Pemimpin Masa Depan Berwawasan Ilmu dan Kelestarian',
                'subtitle' => 'Universitas Biru Air memadukan riset unggulan, teknologi terapan, dan nilai pengabdian masyarakat untuk menjawab tantangan global.',
                'cta_label' => 'Jelajahi Program Studi',
                'cta_url' => route('public.program-studi'),
                'secondary_label' => 'Profil Universitas',
                'secondary_url' => route('public.profil'),
                'accent_icon' => 'school',
                'gradient' => 'from-[#0F2A52] via-[#163058] to-[#006591]',
            ],
            [
                'badge' => 'Riset Unggulan 2026',
                'title' => 'Pusat Riset Hidrologi & Energi Terbarukan Berstandar Internasional',
                'subtitle' => 'Kolaborasi peneliti Universitas Biru Air bersama mitra industri dan universitas di Asia Tenggara menghasilkan inovasi pengelolaan air bersih.',
                'cta_label' => 'Baca Berita Riset',
                'cta_url' => route('public.berita.show', 'pusat-riset-hidrologi-luncurkan-inovasi-air-bersih'),
                'secondary_label' => 'Lihat Fasilitas',
                'secondary_url' => route('public.fasilitas'),
                'accent_icon' => 'biotech',
                'gradient' => 'from-[#163058] via-[#0F2A52] to-[#2F4770]',
            ],
            [
                'badge' => 'Kalender Akademik 2026/2027',
                'title' => 'Penerimaan Mahasiswa Baru & Beasiswa Prestasi Tahun Akademik 2026',
                'subtitle' => 'Tersedia beragam skema beasiswa akademik, riset, dan prestasi non-akademik bagi calon mahasiswa sarjana dan pascasarjana.',
                'cta_label' => 'Lihat Pengumuman',
                'cta_url' => route('public.berita.index', ['kategori' => 'Pengumuman']),
                'secondary_label' => 'Semua Berita',
                'secondary_url' => route('public.berita.index'),
                'accent_icon' => 'campaign',
                'gradient' => 'from-[#006591] via-[#0F2A52] to-[#163058]',
            ],
        ];

        $sambutan = [
            'nama' => 'Prof. Dr. Ir. Hendrawan Kusuma, M.Sc.',
            'jabatan' => 'Rektor Universitas Biru Air',
            'kutipan' => 'Pendidikan tinggi bukan sekadar transfer pengetahuan, melainkan ruang pembentukan karakter, integritas ilmiah, dan kepedulian nyata terhadap kelestarian bangsa.',
            'isi' => [
                'Selamat datang di portal resmi Universitas Biru Air. Sebagai institusi pendidikan tinggi yang berakar pada keunggulan riset dan inovasi berkelanjutan, kami berkomitmen menghadirkan ekosistem belajar yang inklusif, modern, dan adaptif terhadap perkembangan zaman.',
                'Melalui sinergi antara sivitas akademika, dunia usaha, dan masyarakat, Universitas Biru Air terus memperkuat perannya dalam mencetak lulusan yang kompeten secara keilmuan sekaligus peka terhadap isu sosial dan lingkungan.',
            ],
        ];

        $allPosts = collect($this->samplePosts());
        $beritaTerbaru = $allPosts->where('kategori', 'Berita')->take(3)->values();
        $pengumumanTerbaru = $allPosts->where('kategori', 'Pengumuman')->take(3)->values();

        $programStudiUnggulan = collect($this->sampleStudyPrograms())->take(4)->values();
        $fasilitasUnggulan = collect($this->sampleFacilities())->take(3)->values();
        $testimonials = $this->sampleTestimonials();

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
        $profil = [
            'nama' => 'Universitas Biru Air',
            'tagline' => 'Unggul dalam Ilmu, Lestari untuk Bangsa',
            'sejarah' => [
                'Didirikan pada tahun 1984 di Surabaya, Universitas Biru Air bermula dari sekolah tinggi teknik kelautan dan pengelolaan sumber daya perairan yang berfokus pada pengembangan teknologi maritim nasional.',
                'Seiring berjalannya waktu dan meningkatnya kepercayaan masyarakat, institusi ini berkembang menjadi universitas komprehensif dengan enam fakultas dan sekolah pascasarjana yang mengintegrasikan sains, teknik, sosial-humaniora, serta kelestarian lingkungan.',
            ],
            'visi' => 'Menjadi universitas riset terkemuka di Asia Tenggara pada tahun 2035 yang unggul dalam pengembangan ilmu pengetahuan, teknologi berkelanjutan, dan pengabdian bagi kemaslahatan bangsa.',
            'misi' => [
                'Menyelenggarakan pendidikan tinggi bermutu tinggi yang adaptif terhadap transformasi digital dan kebutuhan industri berkelanjutan.',
                'Mengembangkan penelitian inovatif dan publikasi ilmiah bereputasi internasional di bidang kelautan, teknologi informasi, dan sumber daya alam.',
                'Melaksanakan pengabdian kepada masyarakat berbasis riset terapan untuk meningkatkan kesejahteraan dan ketahanan lingkungan.',
                'Membangun tata kelola universitas yang transparan, akuntabel, serta menjalin kemitraan strategis di tingkat nasional dan global.',
            ],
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
        $programs = collect($this->sampleStudyPrograms());

        if ($jenjangFilter && in_array($jenjangFilter, ['D3', 'S1', 'S2'], true)) {
            $programs = $programs->where('jenjang', $jenjangFilter)->values();
        }

        return view('public.program-studi', [
            'programs' => $programs,
            'jenjangFilter' => $jenjangFilter,
        ]);
    }

    public function fasilitas(): View
    {
        $facilities = $this->sampleFacilities();

        return view('public.fasilitas', compact('facilities'));
    }

    public function berita(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $items = collect($this->samplePosts());

        if ($kategori !== '' && in_array($kategori, ['Berita', 'Pengumuman'], true)) {
            $items = $items->where('kategori', $kategori);
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $items = $items->filter(function (array $post) use ($needle) {
                return str_contains(mb_strtolower($post['judul']), $needle)
                    || str_contains(mb_strtolower($post['ringkasan']), $needle)
                    || str_contains(mb_strtolower($post['kategori']), $needle);
            });
        }

        $items = $items->values();
        $perPage = 6;
        $currentPage = max(1, (int) $request->query('page', 1));
        $sliced = $items->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $posts = new LengthAwarePaginator(
            $sliced,
            $items->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('public.berita.index', compact('posts', 'search', 'kategori'));
    }

    public function detailBerita(string $slug): View
    {
        $allPosts = collect($this->samplePosts());
        $post = $allPosts->firstWhere('slug', $slug);

        if (! $post) {
            abort(404);
        }

        $relatedPosts = $allPosts
            ->where('slug', '!=', $slug)
            ->take(4)
            ->values();

        return view('public.berita.show', compact('post', 'relatedPosts'));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function samplePosts(): array
    {
        return [
            [
                'slug' => 'pusat-riset-hidrologi-luncurkan-inovasi-air-bersih',
                'judul' => 'Pusat Riset Hidrologi Luncurkan Inovasi Teknologi Filtrasi Air Bersih untuk Wilayah Pesisir',
                'kategori' => 'Berita',
                'tanggal' => '14 Desember 2026',
                'penulis' => 'Humas & Protokoler UBA',
                'ringkasan' => 'Tim peneliti Fakultas Teknik Lingkungan Universitas Biru Air berhasil mengembangkan membran filtrasi hemat energi bagi masyarakat pesisir.',
                'icon' => 'water_drop',
                'konten' => [
                    'Tim peneliti dari Pusat Riset Hidrologi dan Teknologi Lingkungan Universitas Biru Air resmi memperkenalkan prototipe sistem filtrasi air payau berbasis membran komposit generasi terbaru. Inovasi ini dirancang khusus untuk menjawab tantangan akses air bersih di kawasan pesisir dan pulau-pulau kecil.',
                    'Ketua tim peneliti, Dr. Ratna Sari Dewi, menjelaskan bahwa sistem ini mampu menurunkan kadar salinitas hingga memenuhi standar baku mutu air minum dengan konsumsi energi 40 persen lebih rendah dibandingkan metode konvensional.',
                    'Uji coba lapangan telah dilakukan selama enam bulan di tiga desa pesisir Jawa Timur bersama pemerintah daerah dan komunitas setempat. Hasilnya menunjukkan peningkatan kualitas air bersih yang stabil dan perawatan sistem yang mudah dilakukan oleh teknisi lokal.',
                    'Ke depan, Universitas Biru Air menargetkan hilirisasi teknologi ini melalui kerja sama dengan mitra industri nasional agar dapat menjangkau lebih banyak wilayah yang membutuhkan.',
                ],
            ],
            [
                'slug' => 'wisuda-ke-62-universitas-biru-air-kukuhkan-1240-lulusan',
                'judul' => 'Wisuda ke-62 Universitas Biru Air Kukuhkan 1.240 Lulusan Unggul dari Berbagai Disiplin Ilmu',
                'kategori' => 'Berita',
                'tanggal' => '10 Desember 2026',
                'penulis' => 'Biro Akademik',
                'ringkasan' => 'Prosesi wisuda periode akhir tahun 2026 berlangsung khidmat di Auditorium Samudra dengan 38 persen lulusan meraih predikat pujian.',
                'icon' => 'school',
                'konten' => [
                    'Universitas Biru Air menyelenggarakan upacara Wisuda ke-62 bagi 1.240 lulusan program diploma, sarjana, dan magister di Auditorium Samudra Kampus Terpadu Surabaya.',
                    'Dalam pidato sambutannya, Rektor menekankan pentingnya kesiapan lulusan menghadapi dinamika ekonomi hijau dan transformasi digital yang menuntut pembelajaran sepanjang hayat.',
                    'Sebanyak 38 persen wisudawan berhasil meraih predikat cumlaude, sementara beberapa lulusan terbaik telah diterima di perusahaan multinasional maupun melanjutkan studi doktoral dengan beasiswa penuh.',
                ],
            ],
            [
                'slug' => 'jadwal-registrasi-ulang-semester-genap-2026-2027',
                'judul' => 'Pengumuman Jadwal Registrasi Ulang dan Pengisian KRS Semester Genap 2026/2027',
                'kategori' => 'Pengumuman',
                'tanggal' => '8 Desember 2026',
                'penulis' => 'Direktorat Pendidikan',
                'ringkasan' => 'Mahasiswa aktif diwajibkan melakukan registrasi administrasi dan bimbingan KRS mulai tanggal 4 hingga 18 Januari 2027.',
                'icon' => 'event_note',
                'konten' => [
                    'Diberitahukan kepada seluruh mahasiswa aktif Universitas Biru Air jenjang Diploma, Sarjana, dan Pascasarjana bahwa registrasi ulang Semester Genap Tahun Akademik 2026/2027 akan dibuka pada 4 Januari 2027.',
                    'Pengisian Kartu Rencana Studi (KRS) dilakukan melalui portal SIAKAD setelah mahasiswa berkonsultasi dengan Dosen Pembimbing Akademik masing-masing.',
                    'Mahasiswa yang mengalami kendala teknis atau administrasi dapat menghubungi layanan akademik fakultas atau pusat bantuan mahasiswa paling lambat 18 Januari 2027.',
                ],
            ],
            [
                'slug' => 'mahasiswa-informatika-raih-juara-1-kompetisi-ai-nasional',
                'judul' => 'Tim Mahasiswa Teknik Informatika Raih Juara 1 Kompetisi Kecerdasan Buatan Nasional',
                'kategori' => 'Berita',
                'tanggal' => '4 Desember 2026',
                'penulis' => 'Kemahasiswaan UBA',
                'ringkasan' => 'Aplikasi pemantauan kualitas ekosistem sungai berbasis computer vision mengantarkan tim UBA meraih medali emas.',
                'icon' => 'emoji_events',
                'konten' => [
                    'Tiga mahasiswa Program Studi Teknik Informatika Universitas Biru Air sukses meraih Juara 1 pada ajang Kompetisi Inovasi Kecerdasan Buatan Nasional 2026 di Jakarta.',
                    'Karya mereka yang diberi nama AquaWatch memanfaatkan sensor citra dan model pembelajaran mesin ringan untuk mendeteksi sedimentasi serta potensi pencemaran sungai secara waktu nyata.',
                    'Dewan juri mengapresiasi akurasi deteksi serta kesiapan implementasi sistem pada perangkat berbiaya rendah.',
                ],
            ],
            [
                'slug' => 'pembukaan-beasiswa-riset-pascasarjana-2027',
                'judul' => 'Pembukaan Pendaftaran Beasiswa Riset Pascasarjana Periode Awal Tahun 2027',
                'kategori' => 'Pengumuman',
                'tanggal' => '1 Desember 2026',
                'penulis' => 'Sekolah Pascasarjana',
                'ringkasan' => 'Tersedia 50 kuota beasiswa penuh bagi calon mahasiswa magister yang berminat pada riset energi, kelautan, dan informatika.',
                'icon' => 'workspace_premium',
                'konten' => [
                    'Sekolah Pascasarjana Universitas Biru Air membuka kesempatan beasiswa riset bagi lulusan sarjana berprestasi untuk menempuh studi Magister pada tahun akademik 2027.',
                    'Penerima beasiswa akan mendapatkan pembebasan biaya pendidikan penuh, tunjangan riset, serta pendampingan publikasi jurnal internasional.',
                    'Pendaftaran berkas dibuka secara daring hingga 31 Januari 2027.',
                ],
            ],
            [
                'slug' => 'kerjasama-akademik-universitas-biru-air-dan-mitra-maritim',
                'judul' => 'Universitas Biru Air Jalin Kemitraan Strategis dengan Asosiasi Industri Maritim Nasional',
                'kategori' => 'Berita',
                'tanggal' => '25 November 2026',
                'penulis' => 'Kantor Urusan Internasional & Kerjasama',
                'ringkasan' => 'Penandatanganan nota kesepahaman mencakup program magang industri, dosen tamu, dan pengembangan laboratorium bersama.',
                'icon' => 'handshake',
                'konten' => [
                    'Universitas Biru Air menandatangani nota kesepahaman dengan Asosiasi Industri Maritim Nasional untuk memperkuat keterhubungan antara kurikulum kampus dan kebutuhan dunia kerja.',
                    'Melalui kerja sama ini, mahasiswa berkesempatan mengikuti program magang terstruktur selama satu semester di berbagai pelabuhan dan pusat rekayasa perkapalan.',
                ],
            ],
            [
                'slug' => 'edaran-jam-layanan-perpustakaan-masa-ujian-akhir',
                'judul' => 'Edaran Perpanjangan Jam Layanan Perpustakaan Pusat Selama Masa Ujian Akhir Semester',
                'kategori' => 'Pengumuman',
                'tanggal' => '20 November 2026',
                'penulis' => 'UPT Perpustakaan',
                'ringkasan' => 'Perpustakaan Pusat beroperasi hingga pukul 21.00 WIB setiap hari kerja guna mendukung persiapan ujian mahasiswa.',
                'icon' => 'local_library',
                'konten' => [
                    'Dalam rangka mendukung kelancaran belajar mahasiswa selama periode Ujian Akhir Semester, UPT Perpustakaan Pusat Universitas Biru Air memperpanjang jam layanan hingga pukul 21.00 WIB.',
                    'Ruang diskusi kelompok dan akses jurnal elektronik juga tersedia penuh dengan menggunakan akun sivitas akademika.',
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function sampleStudyPrograms(): array
    {
        return [
            [
                'kode' => 'S1-IF',
                'nama' => 'Teknik Informatika',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Teknologi Informasi & Sains Data',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Mempelajari rekayasa perangkat lunak, kecerdasan buatan, keamanan siber, dan komputasi awan untuk solusi industri digital.',
                'icon' => 'terminal',
            ],
            [
                'kode' => 'S1-TL',
                'nama' => 'Teknik Lingkungan',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Teknik & Pengelolaan Sumber Daya',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Berfokus pada rekayasa pengelolaan air bersih, pengendalian pencemaran, dan teknologi lingkungan berkelanjutan.',
                'icon' => 'eco',
            ],
            [
                'kode' => 'S1-IK',
                'nama' => 'Ilmu Kelautan',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Ilmu Kelautan & Perikanan',
                'akreditasi' => 'A',
                'deskripsi' => 'Mengkaji oseanografi, konservasi ekosistem pesisir, bioteknologi laut, serta pemetaan sumber daya maritim.',
                'icon' => 'waves',
            ],
            [
                'kode' => 'S1-MN',
                'nama' => 'Manajemen Bisnis Maritim',
                'jenjang' => 'S1',
                'fakultas' => 'Fakultas Ekonomi & Bisnis',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Memadukan prinsip manajemen modern, rantai pasok logistik pelabuhan, dan kewirausahaan berbasis ekonomi biru.',
                'icon' => 'monitoring',
            ],
            [
                'kode' => 'D3-SI',
                'nama' => 'Sistem Informasi Terapan',
                'jenjang' => 'D3',
                'fakultas' => 'Fakultas Vokasi',
                'akreditasi' => 'Baik Sekali',
                'deskripsi' => 'Program vokasi yang menyiapkan tenaga ahli madya pengembang sistem informasi perusahaan dan administrasi basis data.',
                'icon' => 'dns',
            ],
            [
                'kode' => 'S2-SDA',
                'nama' => 'Magister Pengelolaan Sumber Daya Air',
                'jenjang' => 'S2',
                'fakultas' => 'Sekolah Pascasarjana',
                'akreditasi' => 'Unggul',
                'deskripsi' => 'Program pascasarjana riset multidisiplin dalam tata kelola daerah aliran sungai, hidrologi, dan mitigasi bencana air.',
                'icon' => 'water',
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function sampleFacilities(): array
    {
        return [
            [
                'nama' => 'Perpustakaan Pusat Samudra Ilmu',
                'kategori' => 'Akademik & Riset',
                'lokasi' => 'Gedung Utama Lt. 1–4',
                'kapasitas' => '1.200 Pengunjung',
                'deskripsi' => 'Menyediakan lebih dari 85.000 koleksi buku cetak, akses jurnal internasional, ruang diskusi kedap suara, dan studio multimedia.',
                'icon' => 'local_library',
            ],
            [
                'nama' => 'Laboratorium Hidrologi & Kualitas Air',
                'kategori' => 'Laboratorium Terpadu',
                'lokasi' => 'Gedung Riset Sains Lt. 2',
                'kapasitas' => '60 Peneliti',
                'deskripsi' => 'Dilengkapi instrumen spektrofotometri, simulasi arus fluida, dan unit uji membran filtrasi berstandar nasional.',
                'icon' => 'science',
            ],
            [
                'nama' => 'Pusat Komputasi & Inovasi Digital',
                'kategori' => 'Teknologi Informasi',
                'lokasi' => 'Gedung Teknologi Lt. 3',
                'kapasitas' => '180 Workstation',
                'deskripsi' => 'Menunjang praktikum pemrograman, pemrosesan data besar, dan pelatihan kecerdasan buatan dengan konektivitas fiber optik.',
                'icon' => 'computer',
            ],
            [
                'nama' => 'Auditorium Samudra Biru',
                'kategori' => 'Kegiatan Kampus',
                'lokasi' => 'Kawasan Tengah Kampus',
                'kapasitas' => '1.500 Kursi',
                'deskripsi' => 'Ruang pertemuan utama untuk wisuda, seminar internasional, kuliah umum, dan kegiatan seni budaya sivitas akademika.',
                'icon' => 'theater_comedy',
            ],
            [
                'nama' => 'Asrama Mahasiswa Nusantara',
                'kategori' => 'Hunian & Kesejahteraan',
                'lokasi' => 'Zona Barat Kampus',
                'kapasitas' => '600 Penghuni',
                'deskripsi' => 'Hunian terpadu bagi mahasiswa tahun pertama dan penerima beasiswa dengan akses Wi-Fi, ruang belajar bersama, dan keamanan 24 jam.',
                'icon' => 'apartment',
            ],
            [
                'nama' => 'Klinik Pratama & Pusat Konseling',
                'kategori' => 'Layanan Kesehatan',
                'lokasi' => 'Gedung Layanan Mahasiswa Lt. 1',
                'kapasitas' => 'Layanan Harian',
                'deskripsi' => 'Memberikan layanan pemeriksaan kesehatan umum, pertolongan pertama, serta konseling psikologi bagi seluruh mahasiswa dan staf.',
                'icon' => 'local_hospital',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function sampleTestimonials(): array
    {
        return [
            [
                'inisial' => 'RP',
                'nama' => 'Rizky Pratama',
                'peran' => 'Mahasiswa Teknik Informatika Sem. 7',
                'kutipan' => 'Sistem informasi akademik dan bimbingan dosen yang responsif sangat membantu mahasiswa dalam menyelesaikan riset dan studi tepat waktu.',
            ],
            [
                'inisial' => 'DR',
                'nama' => 'Dr. Diah Rahmawati',
                'peran' => 'Alumni Magister Sumber Daya Air',
                'kutipan' => 'Program pertukaran mahasiswa dan pendanaan riset di sekolah pascasarjana membuka jejaring kolaborasi saya dengan peneliti di Asia Tenggara.',
            ],
            [
                'inisial' => 'NA',
                'nama' => 'Nadia Aulia Putri',
                'peran' => 'Mahasiswa Ilmu Kelautan Sem. 5',
                'kutipan' => 'Fasilitas laboratorium terpadu dan kuliah lapangan pesisir memberikan pengalaman praktik nyata sebelum terjun ke dunia kerja.',
            ],
        ];
    }
}

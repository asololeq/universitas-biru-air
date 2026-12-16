<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use App\Models\Page;
use App\Models\StudyProgram;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Testimonial;
use App\Models\SiteLink;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL', 'admin@biruair.ac.id');
        $adminPassword = env('ADMIN_PASSWORD', 'password123');

        $admin = User::firstOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator Utama',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $editor = User::firstOrCreate(
            ['email' => 'editor@biruair.ac.id'],
            [
                'name' => 'Editor Konten',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'email_verified_at' => now(),
            ]
        );

        // Seed site links
        $siteLinks = [
            ['label' => 'SIAKAD Mahasiswa', 'url' => '#siakad', 'kategori' => 'Sistem Informasi', 'urutan' => 1],
            ['label' => 'E-Learning UBA', 'url' => '#elearning', 'kategori' => 'Sistem Informasi', 'urutan' => 2],
            ['label' => 'Perpustakaan Digital', 'url' => '#digilib', 'kategori' => 'Sistem Informasi', 'urutan' => 3],
            ['label' => 'SIMPEG Dosen & Staf', 'url' => '#simpeg', 'kategori' => 'Sistem Informasi', 'urutan' => 4],
            ['label' => 'Repository Riset', 'url' => '#repo', 'kategori' => 'Sistem Informasi', 'urutan' => 5],
            ['label' => 'Portal Admisi PMB', 'url' => '#pmb', 'kategori' => 'Sistem Informasi', 'urutan' => 6],
        ];
        foreach ($siteLinks as $link) {
            SiteLink::firstOrCreate(['label' => $link['label']], $link);
        }

        // Seed study programs
        $prodis = [
            ['kode' => 'S1-IF', 'nama' => 'Teknik Informatika', 'jenjang' => 'S1', 'fakultas' => 'Fakultas Teknologi Informasi & Sains Data', 'akreditasi' => 'Unggul', 'deskripsi' => 'Mempelajari rekayasa perangkat lunak, kecerdasan buatan, keamanan siber, dan komputasi awan untuk solusi industri digital.', 'icon' => 'terminal', 'urutan' => 1],
            ['kode' => 'S1-TL', 'nama' => 'Teknik Lingkungan', 'jenjang' => 'S1', 'fakultas' => 'Fakultas Teknik & Pengelolaan Sumber Daya', 'akreditasi' => 'Unggul', 'deskripsi' => 'Berfokus pada rekayasa pengelolaan air bersih, pengendalian pencemaran, dan teknologi lingkungan berkelanjutan.', 'icon' => 'eco', 'urutan' => 2],
            ['kode' => 'S1-IK', 'nama' => 'Ilmu Kelautan', 'jenjang' => 'S1', 'fakultas' => 'Fakultas Ilmu Kelautan & Perikanan', 'akreditasi' => 'A', 'deskripsi' => 'Mengkaji oseanografi, konservasi ekosistem pesisir, bioteknologi laut, serta pemetaan sumber daya maritim.', 'icon' => 'waves', 'urutan' => 3],
            ['kode' => 'S1-MN', 'nama' => 'Manajemen Bisnis Maritim', 'jenjang' => 'S1', 'fakultas' => 'Fakultas Ekonomi & Bisnis', 'akreditasi' => 'Unggul', 'deskripsi' => 'Memadukan prinsip manajemen modern, rantai pasok logistik pelabuhan, dan kewirausahaan berbasis ekonomi biru.', 'icon' => 'monitoring', 'urutan' => 4],
            ['kode' => 'D3-SI', 'nama' => 'Sistem Informasi Terapan', 'jenjang' => 'D3', 'fakultas' => 'Fakultas Vokasi', 'akreditasi' => 'Baik Sekali', 'deskripsi' => 'Program vokasi yang menyiapkan tenaga ahli madya pengembang sistem informasi perusahaan dan administrasi basis data.', 'icon' => 'dns', 'urutan' => 5],
            ['kode' => 'S2-SDA', 'nama' => 'Magister Pengelolaan Sumber Daya Air', 'jenjang' => 'S2', 'fakultas' => 'Sekolah Pascasarjana', 'akreditasi' => 'Unggul', 'deskripsi' => 'Program pascasarjana riset multidisiplin dalam tata kelola daerah aliran sungai, hidrologi, dan mitigasi bencana air.', 'icon' => 'water', 'urutan' => 6],
        ];
        foreach ($prodis as $p) {
            StudyProgram::firstOrCreate(['kode' => $p['kode']], $p);
        }

        // Seed facilities
        $facilities = [
            ['nama' => 'Perpustakaan Pusat Samudra Ilmu', 'kategori' => 'Akademik & Riset', 'lokasi' => 'Gedung Utama Lt. 1–4', 'kapasitas' => '1.200 Pengunjung', 'deskripsi' => 'Menyediakan lebih dari 85.000 koleksi buku cetak, akses jurnal internasional, ruang diskusi kedap suara, dan studio multimedia.', 'icon' => 'local_library', 'urutan' => 1],
            ['nama' => 'Laboratorium Hidrologi & Kualitas Air', 'kategori' => 'Laboratorium Terpadu', 'lokasi' => 'Gedung Riset Sains Lt. 2', 'kapasitas' => '60 Peneliti', 'deskripsi' => 'Dilengkapi instrumen spektrofotometri, simulasi arus fluida, dan unit uji membran filtrasi berstandar nasional.', 'icon' => 'science', 'urutan' => 2],
            ['nama' => 'Pusat Komputasi & Inovasi Digital', 'kategori' => 'Teknologi Informasi', 'lokasi' => 'Gedung Teknologi Lt. 3', 'kapasitas' => '180 Workstation', 'deskripsi' => 'Menunjang praktikum pemrograman, pemrosesan data besar, dan pelatihan kecerdasan buatan dengan konektivitas fiber optik.', 'icon' => 'computer', 'urutan' => 3],
            ['nama' => 'Auditorium Samudra Biru', 'kategori' => 'Kegiatan Kampus', 'lokasi' => 'Kawasan Tengah Kampus', 'kapasitas' => '1.500 Kursi', 'deskripsi' => 'Ruang pertemuan utama untuk wisuda, seminar internasional, kuliah umum, dan kegiatan seni budaya sivitas akademika.', 'icon' => 'theater_comedy', 'urutan' => 4],
            ['nama' => 'Asrama Mahasiswa Nusantara', 'kategori' => 'Hunian & Kesejahteraan', 'lokasi' => 'Zona Barat Kampus', 'kapasitas' => '600 Penghuni', 'deskripsi' => 'Hunian terpadu bagi mahasiswa tahun pertama dan penerima beasiswa dengan akses Wi-Fi, ruang belajar bersama, dan keamanan 24 jam.', 'icon' => 'apartment', 'urutan' => 5],
            ['nama' => 'Klinik Pratama & Pusat Konseling', 'kategori' => 'Layanan Kesehatan', 'lokasi' => 'Gedung Layanan Mahasiswa Lt. 1', 'kapasitas' => 'Layanan Harian', 'deskripsi' => 'Memberikan layanan pemeriksaan kesehatan umum, pertolongan pertama, serta konseling psikologi bagi seluruh mahasiswa dan staf.', 'icon' => 'local_hospital', 'urutan' => 6],
        ];
        foreach ($facilities as $f) {
            Facility::firstOrCreate(['nama' => $f['nama']], $f);
        }

        // Seed testimonials
        $testimonials = [
            ['inisial' => 'RP', 'nama' => 'Rizky Pratama', 'peran' => 'Mahasiswa Teknik Informatika Sem. 7', 'kutipan' => 'Sistem informasi akademik dan bimbingan dosen yang responsif sangat membantu mahasiswa dalam menyelesaikan riset dan studi tepat waktu.', 'urutan' => 1],
            ['inisial' => 'DR', 'nama' => 'Dr. Diah Rahmawati', 'peran' => 'Alumni Magister Sumber Daya Air', 'kutipan' => 'Program pertukaran mahasiswa dan pendanaan riset di sekolah pascasarjana membuka jejaring kolaborasi saya dengan peneliti di Asia Tenggara.', 'urutan' => 2],
            ['inisial' => 'NA', 'nama' => 'Nadia Aulia Putri', 'peran' => 'Mahasiswa Ilmu Kelautan Sem. 5', 'kutipan' => 'Fasilitas laboratorium terpadu dan kuliah lapangan pesisir memberikan pengalaman praktik nyata sebelum terjun ke dunia kerja.', 'urutan' => 3],
        ];
        foreach ($testimonials as $t) {
            Testimonial::firstOrCreate(['nama' => $t['nama']], $t);
        }

        // Seed hero slides
        $slides = [
            ['badge' => 'Kampus Maritim & Teknologi Berkelanjutan', 'title' => 'Mencetak Pemimpin Masa Depan Berwawasan Ilmu dan Kelestarian', 'subtitle' => 'Universitas Biru Air memadukan riset unggulan, teknologi terapan, dan nilai pengabdian masyarakat untuk menjawab tantangan global.', 'cta_label' => 'Jelajahi Program Studi', 'cta_url' => '/program-studi', 'secondary_label' => 'Profil Universitas', 'secondary_url' => '/profil', 'accent_icon' => 'school', 'gradient' => 'from-[#0F2A52] via-[#163058] to-[#006591]', 'urutan' => 1, 'is_published' => true],
            ['badge' => 'Riset Unggulan 2026', 'title' => 'Pusat Riset Hidrologi & Energi Terbarukan Berstandar Internasional', 'subtitle' => 'Kolaborasi peneliti Universitas Biru Air bersama mitra industri dan universitas di Asia Tenggara menghasilkan inovasi pengelolaan air bersih.', 'cta_label' => 'Baca Berita Riset', 'cta_url' => '/berita/pusat-riset-hidrologi-luncurkan-inovasi-air-bersih', 'secondary_label' => 'Lihat Fasilitas', 'secondary_url' => '/fasilitas', 'accent_icon' => 'biotech', 'gradient' => 'from-[#163058] via-[#0F2A52] to-[#2F4770]', 'urutan' => 2, 'is_published' => true],
            ['badge' => 'Kalender Akademik 2026/2027', 'title' => 'Penerimaan Mahasiswa Baru & Beasiswa Prestasi Tahun Akademik 2026', 'subtitle' => 'Tersedia beragam skema beasiswa akademik, riset, dan prestasi non-akademik bagi calon mahasiswa sarjana dan pascasarjana.', 'cta_label' => 'Lihat Pengumuman', 'cta_url' => '/berita?kategori=Pengumuman', 'secondary_label' => 'Semua Berita', 'secondary_url' => '/berita', 'accent_icon' => 'campaign', 'gradient' => 'from-[#006591] via-[#0F2A52] to-[#163058]', 'urutan' => 3, 'is_published' => true],
        ];
        foreach ($slides as $s) {
            HeroSlide::firstOrCreate(['badge' => $s['badge']], $s);
        }

        // Seed posts
        $posts = [
            [
                'user_id' => $editor->id,
                'judul' => 'Pusat Riset Hidrologi Luncurkan Inovasi Teknologi Filtrasi Air Bersih untuk Wilayah Pesisir',
                'slug' => 'pusat-riset-hidrologi-luncurkan-inovasi-air-bersih',
                'kategori' => 'Berita',
                'ringkasan' => 'Tim peneliti Fakultas Teknik Lingkungan Universitas Biru Air berhasil mengembangkan membran filtrasi hemat energi bagi masyarakat pesisir.',
                'konten' => "Tim peneliti dari Pusat Riset Hidrologi dan Teknologi Lingkungan Universitas Biru Air resmi memperkenalkan prototipe sistem filtrasi air payau berbasis membran komposit generasi terbaru. Inovasi ini dirancang khusus untuk menjawab tantangan akses air bersih di kawasan pesisir dan pulau-pulau kecil.\n\nKetua tim peneliti, Dr. Ratna Sari Dewi, menjelaskan bahwa sistem ini mampu menurunkan kadar salinitas hingga memenuhi standar baku mutu air minum dengan konsumsi energi 40 persen lebih rendah dibandingkan metode konvensional.\n\nUji coba lapangan telah dilakukan selama enam bulan di tiga desa pesisir Jawa Timur bersama pemerintah daerah dan komunitas setempat. Hasilnya menunjukkan peningkatan kualitas air bersih yang stabil dan perawatan sistem yang mudah dilakukan oleh teknisi lokal.",
                'is_published' => true,
                'published_at' => now(),
            ],
            [
                'user_id' => $editor->id,
                'judul' => 'Wisuda ke-62 Universitas Biru Air Kukuhkan 1.240 Lulusan Unggul dari Berbagai Disiplin Ilmu',
                'slug' => 'wisuda-ke-62-universitas-biru-air-kukuhkan-1240-lulusan',
                'kategori' => 'Berita',
                'ringkasan' => 'Prosesi wisuda periode akhir tahun 2026 berlangsung khidmat di Auditorium Samudra dengan 38 persen lulusan meraih predikat pujian.',
                'konten' => "Universitas Biru Air menyelenggarakan upacara Wisuda ke-62 bagi 1.240 lulusan program diploma, sarjana, dan magister di Auditorium Samudra Kampus Terpadu Surabaya.\n\nDalam pidato sambutannya, Rektor menekankan pentingnya kesiapan lulusan menghadapi dinamika ekonomi hijau dan transformasi digital yang menuntut pembelajaran sepanjang hayat.\n\nSebanyak 38 persen wisudawan berhasil meraih predikat cumlaude, sementara beberapa lulusan terbaik telah diterima di perusahaan multinasional maupun melanjutkan studi doktoral dengan beasiswa penuh.",
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'user_id' => $admin->id,
                'judul' => 'Pengumuman Jadwal Registrasi Ulang dan Pengisian KRS Semester Genap 2026/2027',
                'slug' => 'jadwal-registrasi-ulang-semester-genap-2026-2027',
                'kategori' => 'Pengumuman',
                'ringkasan' => 'Mahasiswa aktif diwajibkan melakukan registrasi administrasi dan bimbingan KRS mulai tanggal 4 hingga 18 Januari 2027.',
                'konten' => "Diberitahukan kepada seluruh mahasiswa aktif Universitas Biru Air jenjang Diploma, Sarjana, dan Pascasarjana bahwa registrasi ulang Semester Genap Tahun Akademik 2026/2027 akan dibuka pada 4 Januari 2027.\n\nPengisian Kartu Rencana Studi (KRS) dilakukan melalui portal SIAKAD setelah mahasiswa berkonsultasi dengan Dosen Pembimbing Akademik masing-masing.\n\nMahasiswa yang mengalami kendala teknis atau administrasi dapat menghubungi layanan akademik fakultas atau pusat bantuan mahasiswa paling lambat 18 Januari 2027.",
                'is_published' => true,
                'published_at' => now()->subDays(4),
            ],
        ];

        foreach ($posts as $postData) {
            Post::firstOrCreate(['slug' => $postData['slug']], $postData);
        }
    }
}

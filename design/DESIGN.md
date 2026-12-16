# Design System — Universitas Biru Air

Ringkasan ini diambil dari lima layar Stitch proyek **portal universitas biru air** dan brief desain. Layar sumber berukuran desktop 1280 px; halaman beranda dan berita masing-masing berupa halaman panjang.

## Warna

| Peran | Warna |
| --- | --- |
| Primer / navy | `#0F2A52` |
| Kontainer primer | `#163058` |
| Sekunder / biru | `#006591` |
| Kontainer sekunder | `#C9E6FF` |
| Aksen biru muda | `#34B5FA` |
| Tersier | `#2F4770` |
| Latar dan surface | `#FAF9FD` |
| Surface putih | `#FFFFFF` |
| Surface redup | `#F4F3F7`, `#EFEDF1`, `#E9E7EB` |
| Teks utama | `#1A1B1E` |
| Teks sekunder | `#44474E` |
| Garis / outline | `#74777F`, `#C4C6D0` |
| Sukses | `#15803D` |
| Peringatan | `#B45309` |
| Error | `#BA1A1A` |

## Tipografi

- **PT Serif** untuk display dan heading agar tampilan institusional.
- **PT Sans** untuk judul UI, body, label, tombol, dan navigasi.
- **Spline Sans Mono** untuk metadata teknis atau nilai ringkas.
- Ukuran inti: display 48/36 px; headline 28/24/20 px; title 20/16/14 px; body 18/16/14 px; label 14/12/11 px. Angka pertama adalah ukuran font; line-height mengikuti skala 56, 44, 36, 32, 28, 24, 20, atau 16 px.
- Bobot heading dan label umumnya 700; teks body 400.

## Jarak dan bentuk

- Skala gutter: **4, 8, 16, 24, 32 px**.
- Jarak antarbagian: **64 px**; margin halaman desktop: **32 px**.
- Radius: **4, 8, 12, 16, 24 px**, serta pill `9999 px`.
- Gunakan kontainer terpusat dengan lebar maksimum sekitar 1280 px; pertahankan gutter responsif pada viewport sempit sesuai kriteria PRD (360 px dan 1366 px).

## Komponen dan pola

- **Navigasi publik**: header putih melekat di atas, identitas kampus, tautan halaman, dan tombol Portal Admin.
- **Hero beranda**: bidang navy, teks kontras, gambar sorotan, dan kontrol slider.
- **Kartu konten**: kartu berita, pengumuman, program studi, fasilitas, dan testimoni memakai surface putih, border tipis, radius 8–12 px, serta hierarki judul/body yang konsisten.
- **Halaman berita**: header halaman navy, breadcrumb, pencarian, detail artikel dan daftar berita, dengan paginasi/penanda kategori.
- **Login admin**: kartu formulir terpusat, input berlabel, fokus biru, pilihan sesi, tombol primer, dan bantuan/footer.
- **Area admin**: sidebar navigasi, header halaman, kartu ringkasan, tabel berita dengan pencarian/filter/status, serta formulir edit.
- **Kontrol umum**: tombol primer navy, tombol sekunder ber-outline, input dengan border abu-abu, indikator fokus sekunder, ikon Material Symbols.

## Berkas layar

- `01-beranda.html` dan `01-beranda.png`
- `02-daftar-detail-berita.html` dan `02-daftar-detail-berita.png`
- `03-login-admin.html` dan `03-login-admin.png`
- `04-dashboard-admin.html` dan `04-dashboard-admin.png`
- `05-kelola-berita.html` dan `05-kelola-berita.png`

File HTML login ditata ulang sebagai salinan statis tanpa nilai email/kata sandi contoh dari mockup. Screenshot dibuat dari HTML lokal jika aset screenshot tidak disertakan oleh Stitch.

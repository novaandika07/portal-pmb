# PRD: Portal Penerimaan Mahasiswa Baru (PMB)

Proyek UAS Web, individu (proyek no. 25). Batas pengumpulan: 29 Desember 2026.

## 1. Tujuan

- Menyediakan satu halaman informasi PMB yang mudah dibaca.
- Menampilkan jalur seleksi terbaru dari database.
- Mengumpulkan data calon mahasiswa yang berminat.
- Memudahkan admin mengelola jalur seleksi dan data peminat.

**Di luar lingkup:** akun calon mahasiswa, pendaftaran resmi, unggah berkas, pembayaran, ujian online, notifikasi email, dan CRUD untuk konten statis.

## 2. Stack

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13 (PHP 8.3+) |
| Tampilan | Blade, Tailwind CSS, Alpine.js |
| Database lokal | MySQL |
| Database produksi | PostgreSQL (Supabase) |
| Hosting | Vercel (runtime PHP komunitas, `vercel-php`) |

## 3. Fitur Publik

Halaman publik dibagi menjadi dua halaman dengan navbar dan footer yang sama serta menu hamburger di layar kecil:

### 3.1 Beranda (`/`)

| No | Bagian | Isi | Sumber data |
|---|---|---|---|
| 1 | Hero | Judul, tahun akademik, tombol "Daftar Minat" ke `/jalur-seleksi#form-minat` | Statis |
| 2 | Sambutan | Foto dan sambutan pimpinan | Statis |
| 3 | Visi-Misi | Satu visi dan daftar misi | Statis |
| 4 | Program Studi | Kartu nama, jenjang, deskripsi | `config/pmb.php` |
| 5 | Berita | 1 berita utama dan 2 berita lainnya | Statis |
| 6 | Pengumuman | Daftar pengumuman dengan tanggal | Statis |
| 7 | Fasilitas | Kartu foto dan nama fasilitas | Statis |
| 8 | Ajakan Daftar Minat | Banner dengan tombol menuju `/jalur-seleksi#form-minat` | Statis |
| 9 | Footer | Alamat, kontak, daftar program studi, hak cipta | Statis & `config/pmb.php` |

### 3.2 Jalur Seleksi (`/jalur-seleksi`)

| No | Bagian | Isi | Sumber data |
|---|---|---|---|
| 1 | Daftar & Detail Jalur Seleksi | Nama, deskripsi, syarat, periode, kuota, status | Tabel `admission_paths` |
| 2 | Form Minat | Formulir calon mahasiswa (`POST /jalur-seleksi`) | Disimpan ke `inquiries` |

Aturan jalur seleksi:

- Hanya jalur dengan `is_active = true` yang tampil.
- Status **Dibuka** jika hari ini berada di antara `start_date` dan `end_date` (termasuk kedua tanggal itu), **Segera** jika belum mulai, dan **Ditutup** jika sudah lewat.
- Zona waktu aplikasi: `Asia/Makassar`.
- Jika belum ada jalur, tampilkan pesan "Belum ada jalur seleksi".

## 4. Fitur Admin

| Halaman | Rute | Fungsi |
|---|---|---|
| Login | `/login` | Masuk dengan email dan password, lalu logout lewat tombol |
| Jalur Seleksi | `/admin/admission-paths` | Daftar, tambah, detail, ubah, hapus |
| Data Peminat | `/admin/inquiries` | Daftar, tambah, detail, ubah, hapus, cari nama/email, filter status |

- Daftar data memakai pagination 10 baris.
- Hapus data harus lewat konfirmasi.
- Setiap aksi berhasil atau gagal menampilkan pesan.
- Jalur yang sudah punya peminat tidak bisa dihapus, hanya bisa dinonaktifkan.

## 5. Hak Akses

| Aksi | Pengunjung | Admin |
|---|:---:|:---:|
| Melihat halaman publik | Ya | Ya |
| Mengirim form minat | Ya | Ya |
| Mengelola jalur seleksi | Tidak | Ya |
| Melihat dan mengelola data peminat | Tidak | Ya |

- Semua rute `/admin/*` memakai middleware `auth`.
- Tidak ada registrasi publik. Akun admin dibuat lewat seeder, dengan password dari variabel `.env`.
- Karena tidak ada akun selain admin, tabel `users` tidak memerlukan kolom role.

## 6. Struktur Data

Tipe ditulis sebagai tipe migrasi Laravel agar berjalan di MySQL dan PostgreSQL. Tabel `users` memakai bawaan Laravel.

### 6.1 `admission_paths`

| Kolom | Tipe | Aturan |
|---|---|---|
| `id` | id (bigint) | Primary key |
| `name` | string(100) | Wajib, unik |
| `description` | text | Wajib |
| `requirements` | text | Wajib |
| `start_date` | date | Wajib |
| `end_date` | date | Wajib |
| `quota` | unsignedInteger | Wajib |
| `is_active` | boolean | Default `true` |
| `created_at`, `updated_at` | timestamp | Otomatis |

### 6.2 `inquiries`

| Kolom | Tipe | Aturan |
|---|---|---|
| `id` | id (bigint) | Primary key |
| `admission_path_id` | foreignId | FK ke `admission_paths`, `restrictOnDelete` |
| `name` | string(100) | Wajib |
| `email` | string(150) | Wajib |
| `phone` | string(20) | Wajib |
| `school_origin` | string(150) | Wajib |
| `study_program` | string(100) | Wajib |
| `message` | text | Boleh kosong |
| `status` | string(20) | Default `baru`; pilihan `baru`, `dihubungi`, `selesai` |
| `created_at`, `updated_at` | timestamp | Otomatis |

Relasi: satu jalur seleksi memiliki banyak peminat.

## 7. Validasi Form

Validasi dilakukan di server memakai Form Request. Pesan error berbahasa Indonesia, tampil di bawah kolom, dan isian lama tidak hilang.

### 7.1 Form minat (publik dan admin)

| Kolom | Validasi |
|---|---|
| `name` | required, string, min:3, max:100 |
| `email` | required, email, max:150 |
| `phone` | required, regex `^(\+62\|62\|0)8[0-9]{7,12}$` |
| `school_origin` | required, string, max:150 |
| `study_program` | required, harus ada di daftar `config/pmb.php` |
| `admission_path_id` | required, exists di `admission_paths` |
| `message` | nullable, string, max:500 |
| `status` | hanya admin: required, in:baru,dihubungi,selesai |

- Di form publik, pilihan jalur hanya yang aktif dan belum ditutup. Aturan ini juga diperiksa di server.
- Form publik tidak menerima `status` dari pengunjung.
- Perlindungan: CSRF dan `throttle:5,1` (maksimal 5 kiriman per menit).

### 7.2 Form jalur seleksi

| Kolom | Validasi |
|---|---|
| `name` | required, max:100, unik (kecuali data yang sedang diubah) |
| `description` | required, string |
| `requirements` | required, string |
| `start_date` | required, date |
| `end_date` | required, date, after_or_equal:start_date |
| `quota` | required, integer, min:1, max:10000 |
| `is_active` | boolean |

### 7.3 Login

`email` wajib berformat email dan `password` wajib diisi. Percobaan login dibatasi 5 kali per menit.

## 8. Tampilan

- Mobile-first dengan breakpoint Tailwind.
- **360 px:** satu kolom, menu hamburger (Alpine.js), tombol minimal setinggi 44 px.
- **1366 px:** kartu 3 atau 4 kolom, konten di tengah dengan `max-w-7xl`.
- Halaman tidak boleh bisa digeser ke samping. Tabel admin digulir di dalam wadahnya sendiri (`overflow-x-auto`).

## 9. Catatan Deploy

- Kembangkan di MySQL, lalu jalankan migrasi yang sama ke Supabase. Hindari raw SQL khusus MySQL.
- Gunakan koneksi **pooler** Supabase, bukan koneksi langsung.
- Aktifkan Row Level Security pada semua tabel di schema `public`, atau matikan Data API, agar data peminat tidak terbuka lewat API Supabase.
- Sistem berkas Vercel hanya bisa ditulis di `/tmp`. Atur `SESSION_DRIVER=database`, `CACHE_STORE=database`, `LOG_CHANNEL=stderr`, dan arahkan hasil kompilasi Blade ke `/tmp`.
- Set `APP_KEY`, `APP_DEBUG=false`, `APP_URL`, dan kredensial database di Environment Variables Vercel. Jangan commit `.env`.
- Build aset Tailwind dan Alpine dengan Vite.

## 10. Kriteria Selesai

**Publik**
- [ ] Kesepuluh bagian di Bagian 3 tampil.
- [ ] Jalur yang dinonaktifkan admin hilang dari halaman publik.
- [ ] Form valid tersimpan ke `inquiries` dan menampilkan pesan sukses.
- [ ] Form kosong, email salah, atau nomor HP salah ditolak dengan pesan per kolom.
- [ ] Kiriman ke-6 dalam satu menit ditolak.

**Admin**
- [ ] Membuka `/admin/inquiries` tanpa login diarahkan ke `/login`.
- [ ] Login benar berhasil, login salah ditolak, dan logout berfungsi.
- [ ] Tambah, lihat, ubah, dan hapus berjalan untuk kedua tabel.
- [ ] `end_date` sebelum `start_date` ditolak.
- [ ] Menghapus jalur yang punya peminat ditolak dengan pesan, tanpa error 500.
- [ ] Pencarian dan filter peminat berfungsi.

**Tampilan**
- [ ] Di lebar 360 px dan 1366 px tidak ada scroll horizontal pada halaman.
- [ ] Menu hamburger bisa dibuka dan ditutup di 360 px.

**Deploy**
- [ ] `php artisan migrate:fresh --seed` berhasil di MySQL lokal.
- [ ] Migrasi berhasil di Supabase.
- [ ] URL Vercel bisa dibuka, CSS termuat, dan form serta login berfungsi.
- [ ] Data peminat tidak bisa dibaca lewat API Supabase dengan anon key.

# AGENTS.md

Aturan untuk agen koding di proyek **Portal PMB**. Acuan fitur ada di `docs/PRD.md`, acuan tampilan di `docs/prompt-desain.md`. Jangan menambah fitur di luar PRD.

## Stack

- Laravel 13, PHP 8.3+
- Blade, Tailwind CSS, Alpine.js, Vite
- MySQL (lokal), PostgreSQL Supabase (produksi)
- Vercel dengan runtime `vercel-php`

Jangan menambah framework frontend (React, Vue, Livewire) atau paket admin panel. Tanyakan dulu sebelum memasang dependensi baru.

## Struktur Folder

```
app/Http/Controllers/          PublicController, AuthController
app/Http/Controllers/Admin/    AdmissionPathController, InquiryController
app/Http/Requests/             Form Request
app/Models/                    User, AdmissionPath, Inquiry
config/pmb.php                 daftar program studi
database/migrations/           skema tabel
database/seeders/              admin dan contoh jalur seleksi
resources/views/layouts/       public, admin
resources/views/components/    komponen Blade
resources/views/public/        halaman publik
resources/views/auth/          login
resources/views/admin/         admission-paths, inquiries
routes/web.php
api/index.php, vercel.json     deploy Vercel
docs/
```

## Konvensi Penamaan

| Hal | Konvensi | Contoh |
|---|---|---|
| Class, model | PascalCase, tunggal | `AdmissionPath` |
| Method, variabel | camelCase | `openPaths` |
| Tabel, kolom | snake_case, tabel jamak | `admission_paths`, `start_date` |
| File view | kebab-case | `section-hero.blade.php` |
| Route name | titik | `admin.inquiries.index` |
| URL | kebab-case | `/admin/admission-paths` |

Kode memakai bahasa Inggris. Teks antarmuka dan pesan error memakai bahasa Indonesia.

## Aturan Kode

- Ikuti PSR-12, rapikan dengan `./vendor/bin/pint`.
- CRUD memakai resource controller dan Form Request.
- Model wajib mendefinisikan `$fillable`, cast, dan relasi.
- Semua form memakai `@csrf`. Output memakai `{{ }}`, bukan `{!! !!}`.
- Rute admin berada di grup middleware `auth`.
- Query harus berjalan di MySQL dan PostgreSQL. Hindari raw SQL.
- `env()` hanya dipanggil di dalam folder `config/`.
- Tampilan mobile-first, cek di 360 px dan 1366 px.

## Perintah

Persiapan pertama:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# isi kredensial database, ADMIN_EMAIL, ADMIN_PASSWORD di .env
php artisan migrate --seed
```

Menjalankan (dua terminal):

```bash
php artisan serve
npm run dev
```

Sebelum commit:

```bash
./vendor/bin/pint
php artisan test
npm run build
```

## Larangan

- **Jangan commit `.env`, API key, password, `APP_KEY`, atau kredensial Supabase.**
- Jangan menulis rahasia di kode, seeder, dokumen, atau `vercel.json`.
- `.env.example` hanya berisi nama variabel tanpa nilai rahasia.
- Jangan menjalankan `migrate:fresh`, `migrate:refresh`, atau `db:wipe` pada database Supabase.
- Jangan commit `vendor/`, `node_modules/`, atau `public/build/`.
- Jangan mengubah migrasi yang sudah dijalankan di produksi. Buat migrasi baru.

## Selesai Jika

Kriteria di Bagian 10 `docs/PRD.md` terpenuhi untuk fitur yang dikerjakan.

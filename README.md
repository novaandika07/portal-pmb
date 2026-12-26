# Portal PMB: Nova Institut Technology

Portal Penerimaan Mahasiswa Baru dengan informasi kampus, jalur seleksi, form minat calon mahasiswa, dan panel admin.

**Website:** https://portal-pmb-eight.vercel.app

> Proyek UAS IMK, Teknik Informatika 3B, Politeknik Negeri Banjarmasin. Nama kampus dan isinya fiktif, hanya untuk tugas kuliah.

## Fitur

**Publik**
- Beranda: sambutan, visi-misi, program studi, berita, pengumuman, dan fasilitas
- Daftar jalur seleksi beserta status, periode, dan kuota
- Form minat dengan validasi dan batas pengiriman

**Admin**
- Login dan logout
- CRUD jalur seleksi
- CRUD data peminat, pencarian, dan filter status

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | Laravel 13 |
| Tampilan | Blade, Tailwind CSS, Alpine.js, Vite |
| Database | MySQL (lokal), PostgreSQL Supabase (online) |
| Hosting | Vercel (`vercel-php`) |
| Alat bantu | Google Stitch, Antigravity, OpenCode |

## Menjalankan di Lokal

Butuh PHP 8.4 atau lebih baru, Composer, Node.js, dan MySQL.

```bash
git clone https://github.com/novaandika07/portal-pmb.git
cd portal-pmb
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur `.env` (di Windows, pakai `copy` sebagai pengganti `cp`):

```ini
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_pmb
DB_USERNAME=root
DB_PASSWORD=

ADMIN_EMAIL=
ADMIN_PASSWORD=
```

Lalu jalankan:

```bash
php artisan migrate --seed
php artisan serve
```

Di terminal kedua:

```bash
npm run dev
```

Buka `http://127.0.0.1:8000`. Halaman admin ada di `/login`.

## Pengujian

```bash
php artisan test
```

## Dokumentasi

- [PRD](docs/PRD.md)
- [Prompt desain](docs/prompt-desain.md)
- [Aturan agen koding](AGENTS.md)

## Pembuat

Nova Andika (C030325113)
# Prompt Desain untuk Google Stitch

Cara pakai: kirim **Prompt Dasar** lebih dulu, lalu kirim prompt halaman satu per satu. Buat versi desktop dan mobile untuk setiap halaman.

## 1. Prompt Dasar

```
Rancang UI portal Penerimaan Mahasiswa Baru (PMB) sebuah perguruan tinggi.
Semua teks berbahasa Indonesia. Gaya: bersih, modern, akademik, sederhana,
mudah diimplementasikan dengan Tailwind CSS.

Warna:
- Primer (biru tua): #1E3A8A
- Aksen (kuning): #F59E0B, dengan teks #0F172A
- Latar: #F8FAFC, kartu: #FFFFFF
- Teks: #0F172A, teks sekunder: #475569, garis: #E2E8F0
- Sukses: #15803D, bahaya: #B91C1C

Tipografi: Plus Jakarta Sans untuk judul (bold), Inter untuk isi.
Desktop: H1 48px, H2 30px, isi 16px. Mobile: H1 30px, H2 24px, isi 16px.

Komponen: sudut membulat 8-12px, bayangan tipis, jarak antar bagian lega,
kontras tinggi, setiap input punya label.

Desktop: lebar 1366px, konten maksimal 1280px di tengah.
Mobile: lebar 360px, satu kolom, menu hamburger, tombol minimal 44px,
tanpa scroll horizontal.
```

## 2. Halaman Publik (Beranda)

```
Buat halaman beranda satu halaman dengan urutan:
1. Navbar: logo, menu anchor, tombol "Saya Berminat"
2. Hero: judul PMB, tahun akademik, deskripsi singkat, tombol "Saya Berminat"
   dan "Lihat Jalur Seleksi", foto kampus
3. Sambutan: foto pimpinan, nama, jabatan, teks sambutan
4. Berita: 3 kartu (gambar, tanggal, judul, ringkasan)
5. Pengumuman: daftar dengan tanggal
6. Visi-Misi: satu visi dan daftar misi
7. Program Studi: kartu nama, jenjang, deskripsi singkat
8. Fasilitas: kartu foto dan nama
9. Jalur Seleksi: kartu nama, deskripsi, syarat, periode, kuota,
   label status Dibuka / Segera / Ditutup
10. Form Minat: nama, email, nomor HP, asal sekolah, program studi (pilihan),
    jalur seleksi (pilihan), pesan (opsional), tombol "Kirim".
    Tampilkan contoh pesan error di bawah input dan pesan sukses
11. Footer: alamat, kontak, media sosial, hak cipta
Desktop: hero dua kolom, kartu 3-4 kolom, form dua kolom.
Mobile: semua satu kolom, menu hamburger terbuka dan tertutup.
```

## 3. Login Admin

```
Buat halaman login admin: kartu di tengah berisi logo, judul "Masuk Admin",
input email, input password, tombol "Masuk", dan contoh pesan login gagal.
Tidak ada tautan registrasi. Versi desktop dan mobile.
```

## 4. Admin: Jalur Seleksi

```
Buat halaman admin dengan sidebar (Jalur Seleksi, Data Peminat, Keluar).
Di mobile, sidebar menjadi menu hamburger.
Layar:
a. Daftar: tombol "Tambah Jalur", tabel nama, periode, kuota, status aktif,
   aksi (detail, ubah, hapus), pagination
b. Form tambah/ubah: nama, deskripsi, syarat, tanggal mulai, tanggal selesai,
   kuota, aktif (checkbox), tombol Simpan dan Batal
c. Detail: semua isian jalur dan jumlah peminat
d. Dialog konfirmasi hapus
Di mobile, tabel digulir di dalam wadahnya sendiri.
```

## 5. Admin: Data Peminat

```
Buat halaman admin dengan layout yang sama seperti Jalur Seleksi.
Layar:
a. Daftar: kolom cari nama/email, filter status, tombol "Tambah Peminat",
   tabel nama, email, nomor HP, program studi, jalur, status,
   aksi (detail, ubah, hapus), pagination
b. Form tambah/ubah: semua isian form minat ditambah status
   (baru, dihubungi, selesai)
c. Detail: semua data peminat termasuk tanggal kirim
d. Dialog konfirmasi hapus dan tampilan saat data kosong
Versi desktop dan mobile.
```

# Prompt Backend (OpenCode)

## 21a. Database
Baca AGENTS.md dan docs/PRD.md. Buat migration, model, relasi, factory,
dan seeder untuk semua tabel di PRD, termasuk kolom role di users.
Seeder membuat admin@stbn.test dan editor@stbn.test, password diambil
dari ADMIN_PASSWORD dan EDITOR_PASSWORD lewat file config.
Isi data contoh bahasa Indonesia. Jangan buat controller dulu.

## 21b. Login dan role (percobaan pertama, dihentikan karena terlalu lama)
Baca AGENTS.md, docs/PRD.md, dan desain di folder design/.
Buat login dan logout berbasis session dengan pembatasan percobaan,
middleware role (admin, editor), dan dashboard admin.
Editor hanya boleh mengakses berita dan pengumuman, selain itu 403.
Tombol "Masuk Portal" mengarah ke /login. Jangan buat registrasi publik.

## 21b. Login dan role (diulang)
Buat login dan logout session, middleware role (admin, editor),
dan dashboard admin di /admin. Pakai throttle bawaan Laravel.
Editor hanya boleh berita dan pengumuman, selain itu 403.
Tombol Masuk Portal mengarah ke /login. Tanpa registrasi.
Jangan membaca folder vendor. Langsung tulis file.

## 21c. Startup dan produk
Buat CRUD startup dan produk khusus admin: Form Request, slug unik,
paginasi, upload gambar maksimal 2 MB pada disk default, tampilkan
dengan Storage::url. Hubungkan halaman publik startup dan produk ke
database, hanya yang published. Tambahkan feature test.
Jangan membaca folder vendor. Langsung tulis file.

## 21d. Berita dan pengumuman
Buat CRUD berita dan pengumuman untuk admin dan editor: Form Request,
slug unik, paginasi, upload gambar maksimal 2 MB pada disk default,
tampilkan dengan Storage::url. Hubungkan beranda dan halaman publiknya
ke database, hanya yang published. Tambahkan feature test.
Jangan membaca folder vendor. Langsung tulis file.

## 21e. CRUD sisanya
Buat CRUD program studi, fasilitas, pengaturan situs, dan pengguna
(/admin/pengguna) khusus admin, dengan validasi dan paginasi.
Hubungkan beranda ke database, hapus angka statistik dummy.
Tambahkan test: editor mendapat 403 di /admin/pengguna.
Jalankan php artisan test. Jangan membaca folder vendor.
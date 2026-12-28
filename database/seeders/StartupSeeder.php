<?php

namespace Database\Seeders;

use App\Models\Startup;
use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StartupSeeder extends Seeder
{
    public function run(): void
    {
        $programs = StudyProgram::all()->keyBy('name');

        $startups = [
            [
                'name' => 'NusaPay Agritech',
                'slug' => 'nusapay-agritech',
                'founder_name' => 'Raka Pratama',
                'study_program' => 'S1 Manajemen',
                'description' => 'Sistem kasir koperasi dan pembiayaan rantai pasok kopi berbasis data panen.',
                'long_description' => "NusaPay Agritech lahir dari keresahan terhadap pencatatan keuangan manual koperasi petani kopi yang rentan terhadap kesalahan pembukuan. Aplikasi kasir berbasis cloud ini menyederhanakan pencatatan penjualan biji kopi, stok gudang, hingga pembagian hasil penjualan anggota koperasi.\n\nDengan riwayat data panen dan transaksi yang terverifikasi, NusaPay juga membantu koperasi membangun profil kredit agar dapat mengakses pembiayaan modal kerja musim panen.",
                'stage' => 'Pendanaan Awal',
                'sector' => 'Fintech',
                'batch' => 'Batch IV',
                'logo' => 'images/logo-nusapay.svg',
                'email' => 'kemitraan@nusapay.stbn.ac.id',
                'phone' => '(021) 5790-4412 ext. 101',
                'is_published' => true,
                'featured' => true,
            ],
            [
                'name' => 'BatikCraft Digital',
                'slug' => 'batikcraft-digital',
                'founder_name' => 'Anisa Maharani',
                'study_program' => 'S1 Bisnis Digital',
                'description' => 'Platform B2B katalog wastra Nusantara dan manajemen inventori pengrajin.',
                'long_description' => "BatikCraft Digital menghubungkan pengrajin batik tulis dan cap lokal langsung dengan pembeli korporat serta distributor internasional. Platform ini menyediakan katalog digital terkurasi lengkap dengan spesifikasi bahan dan estimasi volume produksi.\n\nDi sisi pengrajin, BatikCraft menyediakan fitur manajemen pesanan dan inventori kain sederhana berbahasa Indonesia.",
                'stage' => 'Siap Ekspor',
                'sector' => 'Kreatif',
                'batch' => 'Batch III',
                'logo' => 'images/logo-batikcraft.svg',
                'email' => 'hello@batikcraft.stbn.ac.id',
                'phone' => '(021) 5790-4412 ext. 102',
                'is_published' => true,
                'featured' => true,
            ],
            [
                'name' => 'AgroRantai Nusantara',
                'slug' => 'agrorantai-nusantara',
                'founder_name' => 'Dimas Saputra',
                'study_program' => 'S1 Manajemen',
                'description' => 'Platform traceability kopi spesialti dari petani ke roaster dengan catatan mutu terukur.',
                'long_description' => 'AgroRantai Nusantara membangun sistem ketertelusuran kopi yang mencatat asal kebun, tanggal panen, proses pascapanen, hingga skor cupping. Pembeli kopi dapat memindai kode QR pada kemasan untuk mengetahui perjalanan kopi mereka dari kebun.',
                'stage' => 'Inkubasi',
                'sector' => 'Agribisnis',
                'batch' => 'Batch V',
                'logo' => 'images/logo-agrorantai.svg',
                'email' => 'salam@agrorantai.stbn.ac.id',
                'phone' => '(021) 5790-4412 ext. 103',
                'is_published' => true,
                'featured' => true,
            ],
            [
                'name' => 'EduVenture Class',
                'slug' => 'eduventure-class',
                'founder_name' => 'Nabila Zahra',
                'study_program' => 'S1 Bisnis Digital',
                'description' => 'Kelas daring dan toolkit bisnis praktis untuk meningkatkan kapasitas pemilik UMKM.',
                'long_description' => 'EduVenture Class menyediakan program pelatihan daring berdurasi pendek dengan pendekatan praktik langsung bagi pelaku UMKM dan calon wirausaha. Setiap peserta menerima template spreadsheet keuangan, kanvas bisnis, dan sesi review proposal usaha mingguan.',
                'stage' => 'Pendanaan Awal',
                'sector' => 'Edtech',
                'batch' => 'Batch IV',
                'logo' => 'images/logo-eduventure.svg',
                'email' => 'info@eduventure.stbn.ac.id',
                'phone' => '(021) 5790-4412 ext. 104',
                'is_published' => true,
                'featured' => true,
            ],
            [
                'name' => 'BiruLaut Labs',
                'slug' => 'birulaut-labs',
                'founder_name' => 'Bagas Nugroho',
                'study_program' => 'S1 Bisnis Digital',
                'description' => 'Teknologi pemantau kualitas air budidaya laut berbasis sensor terjangkau dan IoT.',
                'long_description' => 'BiruLaut Labs mengembangkan perangkat sensor kualitas air untuk tambak dan keramba jaring apung yang mengukur suhu, pH, dan kadar oksigen terlarut secara real-time. Data dikirimkan ke dasbor ponsel petani tambak sehingga risiko kematian massal dapat dicegah lebih dini.',
                'stage' => 'Inkubasi',
                'sector' => 'Blue Economy',
                'batch' => 'Batch V',
                'logo' => 'images/logo-birulaut.svg',
                'email' => 'kontak@birulaut.stbn.ac.id',
                'phone' => '(021) 5790-4412 ext. 105',
                'is_published' => true,
                'featured' => false,
            ],
            [
                'name' => 'SehatUMKM',
                'slug' => 'sehatumkm',
                'founder_name' => 'Sinta Amelia',
                'study_program' => 'S1 Manajemen',
                'description' => 'Sistem manajemen stok dan pembukuan sederhana untuk apotek serta klinik kecil.',
                'long_description' => 'SehatUMKM membantu apotek mandiri dan klinik kecil mengelola stok obat, masa kedaluwarsa, serta laporan keuangan harian dalam satu aplikasi ringan. Sistem peringatan dini membantu pemilik usaha mengurangi kerugian akibat obat kedaluwarsa.',
                'stage' => 'Pra-Inkubasi',
                'sector' => 'Healthtech',
                'batch' => 'Batch VI',
                'logo' => 'images/logo-sehatumkm.svg',
                'email' => 'halo@sehatumkm.stbn.ac.id',
                'phone' => '(021) 5790-4412 ext. 106',
                'is_published' => true,
                'featured' => false,
            ],
            [
                'name' => 'KreasiPangan',
                'slug' => 'kreasipangan',
                'founder_name' => 'Yoga Prasetyo',
                'study_program' => 'S1 Manajemen',
                'description' => 'Produsen camilan lokal inovatif dan sambal kemasan dengan bahan baku UMKM pangan.',
                'long_description' => 'KreasiPangan mengolah bahan pangan lokal menjadi camilan modern dan sambal kemasan praktis dengan cita rasa khas Nusantara. Produk diproduksi di dapur bersama berstandar higienis dengan sertifikasi P-IRT dan izin edar lengkap.',
                'stage' => 'Pendanaan Awal',
                'sector' => 'Foodtech',
                'batch' => 'Batch IV',
                'logo' => 'images/logo-kreasipangan.svg',
                'email' => 'pesan@kreasipangan.stbn.ac.id',
                'phone' => '(021) 5790-4412 ext. 107',
                'is_published' => true,
                'featured' => false,
            ],
            [
                'name' => 'Aruna Logistik',
                'slug' => 'aruna-logistik',
                'founder_name' => 'Farhan Hidayat',
                'study_program' => 'Magister Manajemen',
                'description' => 'Solusi optimasi rute pengiriman dan pengemasan ramah lingkungan untuk pengiriman antar kota.',
                'long_description' => 'Aruna Logistik membantu perusahaan distribusi dan UMKM e-commerce memangkas biaya kirim melalui algoritma penggabungan rute dan pemilihan armada yang tepat. Aruna juga menyediakan kotak kemasan berbahan serat daur ulang yang dapat digunakan kembali.',
                'stage' => 'Siap Ekspor',
                'sector' => 'Logistik',
                'batch' => 'Batch II',
                'logo' => 'images/logo-arunalogistik.svg',
                'email' => 'support@arunalogistik.stbn.ac.id',
                'phone' => '(021) 5790-4412 ext. 108',
                'is_published' => true,
                'featured' => false,
            ],
            [
                'name' => 'Proyek Internal Terbatas',
                'slug' => 'proyek-internal-terbatas',
                'founder_name' => 'Internal',
                'study_program' => 'S1 Manajemen',
                'description' => 'Data proyek internal yang belum dipublikasikan dan tidak tampil di direktori publik.',
                'long_description' => 'Data ini disembunyikan melalui penanda is_published agar tidak tampil pada halaman publik.',
                'stage' => 'Pra-Inkubasi',
                'sector' => 'Internal',
                'batch' => 'Internal',
                'logo' => 'images/logo-agrorantai.svg',
                'email' => 'internal@stbn.ac.id',
                'phone' => '-',
                'is_published' => false,
                'featured' => false,
            ],
        ];

        foreach ($startups as $startup) {
            $programName = $startup['study_program'];
            unset($startup['study_program']);

            Startup::updateOrCreate(
                ['slug' => $startup['slug']],
                [...$startup, 'study_program_id' => $programs->get($programName)->id]
            );
        }
    }
}

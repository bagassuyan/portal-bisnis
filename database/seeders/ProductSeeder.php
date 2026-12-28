<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Startup;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $startups = Startup::all()->keyBy('slug');

        $products = [
            ['startup' => 'nusapay-agritech', 'name' => 'Paket Kasir Koperasi NusaPay', 'slug' => 'paket-kasir-koperasi-nusapay', 'description' => 'Aplikasi kasir cloud untuk pencatatan penjualan panen, stok gudang, dan laporan laba rugi koperasi hingga 3 pengguna.', 'price' => 299000, 'unit' => '/bulan', 'image' => 'images/produk-kasir.svg'],
            ['startup' => 'nusapay-agritech', 'name' => 'Dasbor Analitik Pembiayaan Panen', 'slug' => 'dasbor-analitik-pembiayaan-panen', 'description' => 'Modul analitik kelayakan kredit koperasi dengan rekomendasi plafon pembiayaan berdasarkan histori panen dan cicilan.', 'price' => 850000, 'unit' => '/bulan', 'image' => 'images/produk-panen.svg'],
            ['startup' => 'batikcraft-digital', 'name' => 'Paket Kain Batik Tulis Premium', 'slug' => 'paket-kain-batik-tulis-premium', 'description' => 'Kain katun primissima batik tulis pewarna alam motif klasik Jawa ukuran 2,4 x 1,15 meter, dikurasi langsung pengrajin.', 'price' => 1250000, 'unit' => '/lembar', 'image' => 'images/produk-kain-batik.svg'],
            ['startup' => 'batikcraft-digital', 'name' => 'Kemeja Batik Korporat Custom', 'slug' => 'kemeja-batik-korporat-custom', 'description' => 'Kemeja batik seragam kantor dengan motif logo instansi kustom, bahan katun adem, minimal pemesanan 50 potong.', 'price' => 385000, 'unit' => '/pcs', 'image' => 'images/produk-kemeja-batik.svg'],
            ['startup' => 'agrorantai-nusantara', 'name' => 'Kopi Arabika Petani Mitra (250g)', 'slug' => 'kopi-arabika-petani-mitra-250g', 'description' => 'Biji kopi arabika specialty grade sangrai medium dengan jejak ketertelusuran petani melalui kode QR kemasan.', 'price' => 95000, 'unit' => '/kemasan', 'image' => 'images/produk-kopi-biji.svg'],
            ['startup' => 'agrorantai-nusantara', 'name' => 'Kopi Drip Siap Seduh (10 Sachet)', 'slug' => 'kopi-drip-siap-seduh-10-sachet', 'description' => 'Kopi bubuk robusta premium dalam kemasan drip bag praktis siap seduh tanpa alat khusus, cocok untuk hadiah korporat.', 'price' => 68000, 'unit' => '/kotak', 'image' => 'images/produk-kopi-drip.svg'],
            ['startup' => 'eduventure-class', 'name' => 'Kelas Daring Strategi Pemasaran Digital', 'slug' => 'kelas-daring-strategi-pemasaran-digital', 'description' => 'Pelatihan 4 pertemuan live beserta materi rekaman, template iklan, dan sesi review kampanye UMKM oleh mentor.', 'price' => 450000, 'unit' => '/peserta', 'image' => 'images/produk-kelas.svg'],
            ['startup' => 'eduventure-class', 'name' => 'Toolkit Perencanaan Bisnis UMKM', 'slug' => 'toolkit-perencanaan-bisnis-umkm', 'description' => 'Paket template Excel keuangan otomatis, kanvas model bisnis, dan panduan perhitungan HPP siap pakai untuk UMKM.', 'price' => 175000, 'unit' => '/paket', 'image' => 'images/produk-toolkit.svg'],
            ['startup' => 'birulaut-labs', 'name' => 'Sensor Kualitas Air Budidaya Laut', 'slug' => 'sensor-kualitas-air-budidaya-laut', 'description' => 'Perangkat pemantau suhu, pH, dan oksigen terlarut real-time dengan baterai tahan lama serta notifikasi WhatsApp otomatis.', 'price' => 2400000, 'unit' => '/unit', 'image' => 'images/produk-sensor.svg'],
            ['startup' => 'birulaut-labs', 'name' => 'Tas Belanja Daur Ulang Pesisir', 'slug' => 'tas-belanja-daur-ulang-pesisir', 'description' => 'Tas belanja serbaguna berbahan tenun dari plastik daur ulang pesisir, kuat menampung hingga 12 kg, ramah lingkungan.', 'price' => 55000, 'unit' => '/pcs', 'image' => 'images/produk-daur-ulang.svg'],
            ['startup' => 'sehatumkm', 'name' => 'Aplikasi Manajemen Apotek & Klinik', 'slug' => 'aplikasi-manajemen-apotek-klinik', 'description' => 'Sistem stok obat dengan peringatan kedaluwarsa otomatis, kasir resep, dan pembukuan keuangan harian.', 'price' => 199000, 'unit' => '/bulan', 'image' => 'images/produk-aplikasi-sehat.svg'],
            ['startup' => 'sehatumkm', 'name' => 'Layanan Audit Stok & Stok Opname', 'slug' => 'layanan-audit-stok-stok-opname', 'description' => 'Pendampingan audit inventori berkala untuk merapikan selisih stok, menetapkan kartu stok digital, dan standar penyimpanan.', 'price' => 1250000, 'unit' => '/paket', 'image' => 'images/produk-stok-opname.svg'],
            ['startup' => 'kreasipangan', 'name' => 'Paket Camilan Renyah Pedas (Isi 6)', 'slug' => 'paket-camilan-renyah-pedas-isi-6', 'description' => 'Hampers camilan khas Nusantara berisi 6 pouch varian rasa pedas gurih dan original, cocok untuk acara kantor.', 'price' => 72000, 'unit' => '/paket', 'image' => 'images/produk-snack.svg'],
            ['startup' => 'kreasipangan', 'name' => 'Sambal Nusantara Botol Premium', 'slug' => 'sambal-nusantara-botol-premium', 'description' => 'Sambal cabai segar pilihan dengan rempah autentik tanpa MSG tambahan, dikemas botol kaca kedap udara 200 gram.', 'price' => 32000, 'unit' => '/botol', 'image' => 'images/produk-sambal.svg'],
            ['startup' => 'aruna-logistik', 'name' => 'SaaS Optimasi Rute Pengiriman', 'slug' => 'saas-optimasi-rute-pengiriman', 'description' => 'Perangkat lunak perencanaan rute multi-titik dengan pelacakan pengiriman real-time dan laporan efisiensi bahan bakar.', 'price' => 1500000, 'unit' => '/bulan', 'image' => 'images/produk-rute.svg'],
            ['startup' => 'aruna-logistik', 'name' => 'Kotak Logistik Ramah Lingkungan', 'slug' => 'kotak-logistik-ramah-lingkungan', 'description' => 'Kardus gelombang ganda (double wall) dari bahan kertas daur ulang untuk pengiriman antar kota yang aman.', 'price' => 8500, 'unit' => '/pcs', 'image' => 'images/produk-paket.svg'],
        ];

        foreach ($products as $product) {
            $startupSlug = $product['startup'];
            unset($product['startup']);

            Product::updateOrCreate(
                ['slug' => $product['slug']],
                [...$product, 'startup_id' => $startups->get($startupSlug)->id]
            );
        }
    }
}

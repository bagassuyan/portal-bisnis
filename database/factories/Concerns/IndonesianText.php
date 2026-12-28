<?php

namespace Database\Factories\Concerns;

trait IndonesianText
{
    private const KALIMAT = [
        'Inkubator Bisnis Mahasiswa STBN mendampingi tim lintas program studi sejak tahap validasi ide hingga peluncuran produk.',
        'Pendampingan mentor industri membantu mahasiswa menyusun model bisnis yang layak diuji langsung di pasar.',
        'Kolaborasi dengan UMKM lokal menjadi ruang praktik bagi mahasiswa untuk menerapkan ilmu manajemen dan kewirausahaan.',
        'Program ini menekankan perhitungan unit economics, arus kas, dan strategi akuisisi pelanggan pertama.',
        'Setiap produk binaan melalui proses uji coba terbatas sebelum dipresentasikan kepada mitra investasi.',
        'Mahasiswa berkesempatan mengikuti klinik sertifikasi halal, hak kekayaan intelektual, dan perizinan usaha.',
        'Riset terapan kampus menghasilkan solusi yang dapat langsung dimanfaatkan oleh pelaku usaha kecil dan menengah.',
        'Demo Day menjadi ajang bagi tim binaan untuk mempresentasikan progres produk di hadapan investor dan mitra korporasi.',
        'Pelatihan praktis dilengkapi template perencanaan keuangan, kanvas model bisnis, dan sesi review proposal usaha.',
        'STBN terus memperluas jaringan kemitraan dengan dunia usaha untuk membuka peluang magang dan pendanaan awal.',
    ];

    protected function kalimat(int $jumlah = 1): string
    {
        return implode(' ', fake()->randomElements(self::KALIMAT, min($jumlah, count(self::KALIMAT))));
    }

    protected function paragraf(int $jumlah = 1): string
    {
        return implode("\n\n", array_map(
            fn (): string => $this->kalimat(fake()->numberBetween(2, 4)),
            range(1, $jumlah)
        ));
    }
}

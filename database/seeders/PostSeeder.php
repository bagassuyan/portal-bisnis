<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $editorId = User::where('email', config('portal.accounts.editor.email'))->firstOrFail()->id;

        $posts = [
            [
                'title' => 'STBN Gelar Demo Day Batch IV, 8 Startup Raih Minat Investasi',
                'slug' => 'stbn-gelar-demo-day-batch-iv-8-startup-raih-minat-investasi',
                'category' => 'Inkubator',
                'published_at' => '2026-12-22 09:00:00',
                'image' => 'images/berita-demo-day.svg',
                'image_alt' => 'Ilustrasi panggung Demo Day Inkubator STBN Batch IV',
                'excerpt' => 'Delapan tim startup mahasiswa mempresentasikan solusi fintech dan agroteknologi di hadapan 15 investor institusional.',
                'content' => "Jakarta — Sekolah Tinggi Bisnis Nusantara (STBN) melalui Inkubator Bisnis Mahasiswa resmi menggelar Demo Day Batch IV di Auditorium Utama, Selasa (22/12/2026). Acara ini menjadi puncak rangkaian inkubasi selama enam bulan bagi delapan tim startup binaan.\n\nDelapan startup mempresentasikan model bisnis, traction pengguna, serta rencana ekspansi di hadapan 15 perwakilan investor institusional, modal ventura, dan mitra korporasi. Solusi yang diusung beragam, mulai dari kasir digital koperasi petani hingga manajemen rantai pasok kopi.\n\nKetua STBN, Dr. Bambang Wijaya, M.M., menegaskan bahwa Demo Day bukan sekadar kompetisi presentasi, melainkan pintu masuk bagi karya mahasiswa untuk tumbuh bersama ekosistem industri. \"Kami ingin mahasiswa terbiasa memvalidasi gagasan langsung ke pasar dengan pendekatan data dan perhitungan bisnis yang sehat,\" ujarnya.\n\nBerdasarkan sesi diskusi meja bundar usai presentasi, delapan startup tersebut memperoleh minat tindak lanjut dari investor untuk proses uji tuntas dan diskusi pendanaan awal. Beberapa tim juga menandatangani surat kesepakatan uji coba (pilot project) dengan mitra industri STBN.",
            ],
            [
                'title' => 'Kurikulum Baru Ekonomi Digital & Analitik Bisnis Resmi Diluncurkan',
                'slug' => 'kurikulum-baru-ekonomi-digital-dan-analitik-bisnis-diluncurkan',
                'category' => 'Akademik',
                'published_at' => '2026-12-18 10:00:00',
                'image' => 'images/berita-kurikulum.svg',
                'image_alt' => 'Ilustrasi kurikulum analitik bisnis dan ekonomi digital',
                'excerpt' => 'Program studi S1 Manajemen memperbarui 40% mata kuliah dengan praktik pemodelan keuangan dan kecerdasan bisnis.',
                'content' => "STBN resmi meluncurkan kurikulum baru berbasis ekonomi digital dan analitik bisnis untuk diterapkan mulai Semester Genap Tahun Akademik 2026/2027. Pembaruan ini mencakup pemutakhiran 40% mata kuliah pada Program Studi S1 Manajemen.\n\nMata kuliah baru seperti Pemodelan Keuangan Digital, Kecerdasan Bisnis, Analitik Pelanggan, dan Ekonomi Platform dirancang dengan komposisi 60% praktik proyek dan 40% penguasaan konsep. Mahasiswa bekerja menggunakan studi kasus nyata dari UMKM binaan kampus.\n\nKurikulum ini juga memperkuat keterhubungan antara ruang kelas dan Inkubator Bisnis Mahasiswa. Mahasiswa yang menjalankan startup diinkubasi dapat mengonversi capaian proyek bisnis tertentu menjadi pengakuan Satuan Kredit Semester (SKS) sesuai regulasi Merdeka Belajar Kampus Merdeka.",
            ],
            [
                'title' => 'Kolaborasi Ekspor UMKM Kreatif Bersama Asosiasi Perdagangan',
                'slug' => 'kolaborasi-ekspor-umkm-kreatif-bersama-asosiasi-perdagangan',
                'category' => 'Kemitraan',
                'published_at' => '2026-12-11 08:30:00',
                'image' => 'images/berita-umkm.svg',
                'image_alt' => 'Ilustrasi kain batik dan ekspor produk UMKM kreatif',
                'excerpt' => 'Mahasiswa binaan inkubator mendampingi 25 perajin tekstil lokal menembus pasar Asia Tenggara.',
                'content' => "Tim Kemitraan STBN bersama Inkubator Bisnis menyelenggarakan program pendampingan ekspor bagi 25 perajin tekstil dan UMKM kreatif lokal. Program yang berjalan selama tiga bulan ini berkolaborasi dengan asosiasi perdagangan untuk membuka akses pasar Asia Tenggara.\n\nDalam program ini, mahasiswa binaan inkubator berperan langsung sebagai pendamping digitalisasi UMKM. Mereka membantu penyusunan katalog produk profesional, foto produk, perhitungan Harga Pokok Penjualan (HPP) ekspor, hingga penyiapan dokumen perdagangan internasional.\n\nBatikCraft Digital menjadi salah satu startup binaan yang terlibat aktif dalam pengelolaan katalog B2B para perajin. Kedepannya, STBN berencana memperluas program serupa ke sektor pangan olahan dan kerajinan kayu.",
            ],
            [
                'title' => 'Tim NusaPay Agritech Juara Business Plan Nasional 2026',
                'slug' => 'tim-nusapay-agritech-juara-business-plan-nasional-2026',
                'category' => 'Prestasi',
                'published_at' => '2026-12-05 13:00:00',
                'image' => 'images/berita-prestasi.svg',
                'image_alt' => 'Ilustrasi piala penghargaan business plan nasional',
                'excerpt' => 'Startup binaan STBN mengalahkan 120 tim mahasiswa dari perguruan tinggi se-Indonesia dengan inovasi pembiayaan koperasi.',
                'content' => "Kabar membanggakan datang dari Inkubator Bisnis STBN. Tim NusaPay Agritech yang diketuai Raka Pratama berhasil meraih Juara Pertama Kompetisi Business Plan Nasional 2026 yang diselenggarakan di Jakarta pada Sabtu (5/12/2026).\n\nBerlaga melawan 120 tim dari berbagai perguruan tinggi di Indonesia, NusaPay Agritech mengusung konsep sistem kasir koperasi dan pembiayaan rantai pasok kopi berbasis data panen. Juri menilai solusi ini memiliki model pendapatan yang jelas, dampak sosial yang kuat, serta kelayakan eksekusi yang tinggi.\n\nTim yang dibimbing langsung oleh mentor Inkubator STBN ini sebelumnya telah menguji coba perangkat kasirnya di 14 koperasi petani. Hasil pilot project menunjukkan efisiensi pencatatan transaksi hingga 45% dibandingkan pembukuan manual.",
            ],
            [
                'title' => 'Workshop Validasi Model Bisnis Bersama Praktisi Venture Capital',
                'slug' => 'workshop-validasi-model-bisnis-bersama-praktisi-venture-capital',
                'category' => 'Inkubator',
                'published_at' => '2026-11-28 09:30:00',
                'image' => 'images/berita-workshop.svg',
                'image_alt' => 'Ilustrasi workshop model bisnis dengan catatan ide',
                'excerpt' => 'Lebih dari 60 mahasiswa belajar menguji asumsi pasar, unit economics, dan strategi akuisisi pelanggan pertama.',
                'content' => "Inkubator Bisnis STBN menyelenggarakan Workshop Validasi Model Bisnis yang menghadirkan praktisi venture capital dan pendiri startup tahap awal sebagai fasilitator. Kegiatan ini diikuti oleh lebih dari 60 mahasiswa dengan 20 ide proyek usaha.\n\nSelama satu hari penuh, peserta diajak membedah kanvas model bisnis mereka, khususnya pada bagian proposisi nilai dan segmen pelanggan. Peserta diminta melakukan wawancara problem-solution fit secara langsung melalui simulasi terstruktur dengan panel mentor.\n\nMateri unit economics menjadi perhatian utama. Praktisi membagikan cara sederhana menghitung Customer Acquisition Cost (CAC), Lifetime Value (LTV), dan margin kontribusi agar startup mahasiswa terhindar dari pertumbuhan semu yang mengandalkan bakar uang.",
            ],
            [
                'title' => 'STBN Teken MoU Inkubasi Terapan dengan Empat Perusahaan Teknologi',
                'slug' => 'stbn-teken-mou-inkubasi-terapan-dengan-empat-perusahaan-teknologi',
                'category' => 'Kemitraan',
                'published_at' => '2026-11-19 11:00:00',
                'image' => 'images/berita-mou.svg',
                'image_alt' => 'Ilustrasi penandatanganan dokumen kerja sama',
                'excerpt' => 'Kerja sama strategis mencakup penyediaan mentor teknis, kredit cloud gratis, serta proyek magang bersertifikasi.',
                'content' => "STBN menandatangani Nota Kesepahaman (MoU) kerja sama inkubasi terapan dengan empat perusahaan teknologi nasional di Kampus STBN, Kamis (19/11/2026). Penandatanganan ini memperkuat kapasitas kampus dalam membina startup di sektor perangkat lunak dan layanan digital.\n\nEmpat perusahaan mitra tersebut akan menyediakan mentor teknis secara berkala, pelatihan arsitektur sistem berskala besar, serta fasilitas kredit komputasi awan bagi startup binaan selama masa inkubasi.\n\nSelain dukungan teknis, kerja sama ini membuka program magang bersertifikasi bagi mahasiswa S1 Bisnis Digital dan S1 Manajemen. Mahasiswa berkesempatan mengerjakan proyek nyata di lingkungan perusahaan mitra selama satu semester penuh.",
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                [...$post, 'user_id' => $editorId, 'is_published' => true]
            );
        }

        $existingSlugs = array_column($posts, 'slug');

        foreach (config('dummy.posts', []) as $dummyPost) {
            if (in_array($dummyPost['slug'], $existingSlugs, true)) {
                Post::query()->where('slug', $dummyPost['slug'])->update([
                    'content' => implode("\n\n", $dummyPost['content']),
                    'is_published' => true,
                ]);

                continue;
            }

            Post::updateOrCreate(
                ['slug' => $dummyPost['slug']],
                [
                    'user_id' => $editorId,
                    'title' => $dummyPost['title'],
                    'category' => $dummyPost['category'],
                    'excerpt' => $dummyPost['excerpt'],
                    'content' => implode("\n\n", $dummyPost['content']),
                    'image' => $dummyPost['image'],
                    'image_alt' => $dummyPost['image_alt'] ?? null,
                    'published_at' => $dummyPost['published_at'],
                    'is_published' => true,
                ]
            );
        }
    }
}

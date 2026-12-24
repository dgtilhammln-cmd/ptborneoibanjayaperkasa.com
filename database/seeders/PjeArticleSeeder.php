<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PjeArticleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('articles')->delete();
        Cache::forget('sitemap_xml_content');

        // Update page settings for Articles (PT Borneo Iban Jaya Perkasa)
        $settings = [
            ['key' => 'page_article_hero_label',         'value' => 'ARTIKEL & INSIGHT INDUSTRI', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_article_hero_title',         'value' => 'Wawasan Manufaktur, Fabrikasi & Produk Logam', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_article_hero_desc',          'value' => 'Cerita perjalanan, tips memilih komponen logam & perkakas, hingga panduan jasa potong, plong, tekuk, dan swaging pipa dari PT Borneo Iban Jaya Perkasa Sidoarjo.', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_label',   'value' => 'KONSULTASI & PENAWARAN', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_title',   'value' => 'Butuh Produk Logam atau Jasa Fabrikasi?', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_desc',    'value' => 'Tim PT Borneo Iban Jaya Perkasa di Waru, Sidoarjo siap membantu kebutuhan grosir, satuan, kontrak industri, hingga pesanan custom ke seluruh Indonesia.', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_btn_text','value' => 'Hubungi Kami', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_btn_url', 'value' => '/contact', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_cta_label',         'value' => 'MITRA MANUFAKTUR TERPERCAYA', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_cta_title',         'value' => 'Siap Diskusikan Kebutuhan Produk & Fabrikasi Anda?', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_cta_desc',          'value' => 'Hubungi PT Borneo Iban Jaya Perkasa via WhatsApp 0812-5989-6884 atau (031) 8559-7449. Melayani pengiriman dan kemitraan ke seluruh Indonesia.', 'type' => 'text', 'group' => 'page_hero'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], array_merge($s, ['created_at' => now(), 'updated_at' => now()]));
        }

        $articles = [
            [
                'title'        => 'Dari Produksi Ring UD. Borneo Putra (2007) hingga PT Borneo Iban Jaya Perkasa',
                'slug'         => 'dari-ud-borneo-putra-2007-hingga-pt-borneo-iban-jaya-perkasa',
                'excerpt'      => 'Berawal dari satu jenis produk yaitu ring di tahun 2007, bagaimana PT Borneo Iban Jaya Perkasa di Waru Sidoarjo tumbuh menjadi mitra kontraktor industri, perdagangan, dan jasa fabrikasi logam?',
                'category'     => 'Profil & Cerita Kami',
                'tags'         => ['PT Borneo Iban Jaya Perkasa', 'UD Borneo Putra', 'Manufaktur Sidoarjo', 'P. Mashudi'],
                'is_published' => true,
                'published_at' => now()->subDays(1),
                'views'        => 1420,
                'author'       => 'Tim PT Borneo Iban Jaya Perkasa',
                'meta_title'   => 'Perjalanan PT Borneo Iban Jaya Perkasa Sejak 2007 | Sidoarjo',
                'meta_desc'    => 'Kisah PT Borneo Iban Jaya Perkasa dari UD. Borneo Putra (2007) memproduksi ring hingga resmi menjadi PT (2019) di Waru, Sidoarjo.',
                'meta_keywords'=> 'pt borneo iban jaya perkasa, ud borneo putra, manufaktur logam sidoarjo, p mashudi',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Sejak tahun berapa PT Borneo Iban Jaya Perkasa berdiri?',
                        'a' => 'Perusahaan ini dirintis oleh P. Mashudi pada tahun 2007 dengan nama awal UD. Borneo Putra yang memproduksi ring, lalu resmi berubah menjadi PT Borneo Iban Jaya Perkasa pada tahun 2019.',
                    ],
                    [
                        'q' => 'Apa saja bidang usaha utama PT Borneo Iban Jaya Perkasa saat ini?',
                        'a' => 'Saat ini kami bergerak di tiga pilar utama: kontraktor industri (produksi sesuai kontrak), perdagangan produk berkelanjutan, dan jasa fabrikasi logam (potong, plong, tekuk, dan swaging pipa).',
                    ],
                ],
                'content'      => '<p>Banyak bisnis manufaktur besar di Jawa Timur dimulai dari hal yang sangat spesifik. Begitu pula dengan <strong>PT Borneo Iban Jaya Perkasa</strong>. Saat pertama kali didirikan oleh <strong>P. Mashudi</strong> pada tahun <strong>2007</strong> dengan nama <strong>UD. Borneo Putra</strong>, fokus produksinya cuma satu: <em>ring</em>.</p>'
                    . '<h2>Berawal dari Satu Produk, Tumbuh Karena Kepercayaan</h2>'
                    . '<p>Dari satu produk itu, pelanggan mulai berdatangan dan menanyakan komponen lain. Ada yang butuh part motor, ada yang butuh komponen pagar, sampai pesanan kontrak untuk kebutuhan industri. Karena permintaan pasar terus bertambah, pada tahun <strong>2019</strong> usaha ini resmi naik kelas dan berbadan hukum menjadi <strong>PT Borneo Iban Jaya Perkasa</strong>.</p>'
                    . '<h2>Tiga Pilar Usaha yang Saling Menguatkan</h2>'
                    . '<ul>'
                    . '<li><strong>Kontraktor Industri:</strong> Memproduksi komponen sesuai spesifikasi di surat kontrak, seperti <em>Seal Spacer</em>, <em>Long Screw</em>, dan <em>Panggangan</em>.</li>'
                    . '<li><strong>Perdagangan Berkelanjutan:</strong> Menyuplai produk siap jual seperti <em>Pedal Rem Belakang</em>, <em>Bracket TV Dinding</em>, perkakas tukang, hingga part sound system.</li>'
                    . '<li><strong>Jasa Fabrikasi Logam:</strong> Membantu pelaku usaha dan kontraktor lewat layanan jasa potong, plong, tekuk, dan swaging pipa.</li>'
                    . '</ul>'
                    . '<p>Berlokasi di <strong>Jl. Ngingas Selatan No.31, Waru, Sidoarjo</strong>, kami percaya bahwa hubungan bisnis jangka panjang selalu dimulai dari dua hal sederhana: kualitas yang konsisten dan harga yang masuk akal.</p>',
            ],
            [
                'title'        => 'Mengenal Jasa Potong, Plong, Tekuk & Swaging Pipa: Biar Proyek Gak Buang Waktu',
                'slug'         => 'mengenal-jasa-potong-plong-tekuk-dan-swaging-pipa',
                'excerpt'      => 'Masih sering mengerjakan pemotongan dan pelubangan plat secara manual? Kenali 4 jasa fabrikasi logam dari PT BIJP yang bikin hasil lebih rapi, seragam, dan hemat biaya.',
                'category'     => 'Jasa Fabrikasi',
                'tags'         => ['Jasa Potong', 'Jasa Plong', 'Jasa Tekuk', 'Swaging Pipa', 'Fabrikasi Sidoarjo'],
                'is_published' => true,
                'published_at' => now()->subDays(3),
                'views'        => 1185,
                'author'       => 'Divisi Fabrikasi PT BIJP',
                'meta_title'   => 'Jasa Potong, Plong, Tekuk & Swaging Pipa Sidoarjo | PT BIJP',
                'meta_desc'    => 'Panduan layanan jasa potong, plong, tekuk, dan swaging/tiruskan pipa di Waru Sidoarjo untuk proyek industri & konstruksi seluruh Indonesia.',
                'meta_keywords'=> 'jasa potong logam, jasa plong, jasa tekuk, swaging pipa, tiruskan pipa, sidoarjo',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Apa itu jasa swaging atau tiruskan pipa?',
                        'a' => 'Swaging pipa adalah proses mengecilkan atau meniruskan diameter ujung pipa secara presisi agar pipa bisa disambungkan dengan pipa lain atau masuk ke dudukan komponen tertentu.',
                    ],
                    [
                        'q' => 'Apakah bisa order jasa fabrikasi sesuai gambar kerja atau sampel?',
                        'a' => 'Bisa. Anda cukup kirimkan gambar kerja, ukuran, atau sampel produk ke workshop kami di Waru, Sidoarjo untuk kami hitungkan estimasi pengerjaannya.',
                    ],
                ],
                'content'      => '<p>Dalam pekerjaan fabrikasi logam, hasil yang meleset 1-2 milimeter saja sering bikin proses perakitan di lapangan tersendat. Karena itu, menyerahkan tahap pemrosesan awal ke bengkel fabrikasi yang tepat jauh lebih hemat daripada mengulang pekerjaan dari nol.</p>'
                    . '<h2>1. Jasa Potong Material Logam</h2>'
                    . '<p>Cocok untuk Anda yang butuh potongan plat atau besi dalam jumlah banyak dengan ukuran seragam. Tepi potongan rapi dan siap langsung masuk tahap berikutnya.</p>'
                    . '<h2>2. Jasa Plong (Punching)</h2>'
                    . '<p>Kalau butuh lubang baut atau slot yang posisinya harus persis sama di ratusan lembar plat (misalnya untuk bracket atau pangkon), teknik plong jauh lebih cepat dan konsisten dibanding bor satu per satu.</p>'
                    . '<h2>3. Jasa Tekuk (Bending)</h2>'
                    . '<p>Membentuk sudut L, U, atau lipatan khusus pada plat logam agar kuat menopang beban, seperti pada bracket AC, bracket TV, atau dudukan mesin.</p>'
                    . '<h2>4. Jasa Swaging / Tiruskan Pipa</h2>'
                    . '<p>Punya kebutuhan menyambung pipa atau mengecilkan ujung pipa agar pas dengan soket? Layanan swaging pipa di workshop kami di <strong>Waru, Sidoarjo</strong> siap mengerjakannya dengan rapi dan melayani pengiriman ke seluruh Indonesia.</p>',
            ],
            [
                'title'        => 'Grosir atau Satuan? Tips Belanja Komponen Logam & Perkakas Langsung dari Produsen',
                'slug'         => 'tips-belanja-komponen-logam-grosir-dan-satuan-dari-produsen',
                'excerpt'      => 'Baik beli satuan untuk kebutuhan langsung maupun grosir untuk stok toko dan pabrik, ini keuntungan mengambil barang langsung dari produsen di Sidoarjo.',
                'category'     => 'Panduan Belanja',
                'tags'         => ['Grosir & Satuan', 'Perkakas Tukang', 'Part Motor', 'Seluruh Indonesia'],
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'views'        => 980,
                'author'       => 'Tim Sales PT BIJP',
                'meta_title'   => 'Beli Komponen Logam Grosir & Satuan Langsung Produsen | PT BIJP',
                'meta_desc'    => 'Keuntungan membeli komponen logam, bracket, part motor, dan perkakas secara grosir maupun satuan langsung dari PT Borneo Iban Jaya Perkasa.',
                'meta_keywords'=> 'grosir perkakas, beli satuan komponen logam, produsen bracket tv, pangkon plat nomor',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Apakah di PT Borneo Iban Jaya Perkasa harus beli dalam jumlah besar?',
                        'a' => 'Tidak harus. Untuk produk katalog, kami melayani pembelian satuan maupun grosir/partai besar, dengan pengiriman ke seluruh wilayah Indonesia.',
                    ],
                ],
                'content'      => '<p>Sering kali pembeli bingung: kalau butuh cuma beberapa unit, apakah produsen mau melayani? Di <strong>PT Borneo Iban Jaya Perkasa</strong>, kami membuka pintu untuk keduanya: <strong>pembelian satuan</strong> maupun <strong>grosir partai besar</strong>.</p>'
                    . '<h2>Untuk Kebutuhan Toko &amp; Distributor (Grosir)</h2>'
                    . '<p>Produk seperti <strong>Parang</strong>, <strong>Kapak</strong>, <strong>Tojok/Tombak</strong>, <strong>Lot Tukang Bandul</strong>, <strong>Pedal Rem Belakang</strong>, hingga <strong>Bracket TV &amp; Bracket AC</strong> diproduksi secara berkelanjutan sehingga stok dan harga grosirnya lebih terjaga.</p>'
                    . '<h2>Untuk Kebutuhan Langsung &amp; Bengkel (Satuan)</h2>'
                    . '<p>Bengkel motor, tukang bangunan, atau perakit sound system yang butuh satuan seperti <strong>Kunci Busi 2-Tak Honda</strong>, <strong>Grill Speaker</strong>, atau <strong>Terminal Salon</strong> tetap bisa memesan dengan mudah dan dikirim ke seluruh Indonesia.</p>',
            ],
            [
                'title'        => 'Kenapa Legalitas Resmi (SK Kemenkumham & NIB) Penting untuk Kontrak Pengadaan Logam?',
                'slug'         => 'pentingnya-legalitas-resmi-sk-kemenkumham-dan-nib-dalam-kontrak-industri',
                'excerpt'      => 'Dalam pengadaan B2B dan kontrak industri, harga murah saja tidak cukup. Legalitas perusahaan yang jelas menjamin keamanan transaksi dan kelancaran administrasi pajak.',
                'category'     => 'Kontrak Industri',
                'tags'         => ['Legalitas Perusahaan', 'Kontraktor Industri', 'NIB', 'SK Kemenkumham'],
                'is_published' => true,
                'published_at' => now()->subDays(8),
                'views'        => 845,
                'author'       => 'Tim Legal & Procurement PT BIJP',
                'meta_title'   => 'Legalitas Resmi Mitra Kontraktor Industri | PT Borneo Iban Jaya Perkasa',
                'meta_desc'    => 'PT Borneo Iban Jaya Perkasa memiliki Akta Notaris, SK Kemenkumham AHU-0045445, NPWP, dan NIB resmi untuk kelancaran kontrak industri Anda.',
                'meta_keywords'=> 'legalitas kontraktor industri, nib 9120206942602, sk kemenkumham, seal spacer, long screw',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Apa saja dokumen legalitas yang dimiliki PT Borneo Iban Jaya Perkasa?',
                        'a' => 'Kami memiliki Akta Pendirian Notaris Ida Arwike Frans, SH., KN. No. 03 (09 September 2019), SK Kemenkumham Nomor AHU-0045445.AH.01.01 Tahun 2019, NPWP 92.781.045.7-643.000, dan NIB 9120206942602.',
                    ],
                ],
                'content'      => '<p>Bagi tim <em>procurement</em> atau pengadaan perusahaan, memilih vendor untuk produksi komponen kontrak seperti <strong>Seal Spacer</strong> atau <strong>Long Screw</strong> bukan cuma soal harga per pcs. Jika vendor tidak punya legalitas yang jelas, urusan faktur, kontrak kerja sama, hingga kepastian pengiriman bisa jadi masalah di kemudian hari.</p>'
                    . '<h2>Legalitas Terdaftar di Pemerintah</h2>'
                    . '<p><strong>PT Borneo Iban Jaya Perkasa</strong> telah mengantongi perizinan resmi yang tercatat di pemerintah, antara lain:</p>'
                    . '<ul>'
                    . '<li><strong>Akta Pendirian:</strong> Notaris Ida Arwike Frans, SH., KN., Nomor 03 tanggal 09 September 2019.</li>'
                    . '<li><strong>SK Kemenkumham:</strong> Nomor AHU-0045445.AH.01.01 Tahun 2019.</li>'
                    . '<li><strong>NPWP:</strong> 92.781.045.7-643.000.</li>'
                    . '<li><strong>NIB (Nomor Induk Berusaha):</strong> 9120206942602.</li>'
                    . '</ul>'
                    . '<p>Dengan legalitas yang lengkap, proses kontrak kerja sama menjadi jauh lebih tenang, transparan, dan saling menguntungkan.</p>',
            ],
            [
                'title'        => 'Jangan Asal Pilih! Tips Bracket TV, Bracket AC & Engsel Pintu Besi yang Beneran Awet',
                'slug'         => 'tips-memilih-bracket-tv-bracket-ac-dan-engsel-pintu-besi-yang-awet',
                'excerpt'      => 'Bracket tipis gampang melengkung dan engsel biasa cepat seret? Simak hal sederhana yang perlu dicek sebelum membeli hardware besi untuk rumah maupun proyek.',
                'category'     => 'Tips Produk',
                'tags'         => ['Bracket TV', 'Bracket AC', 'Engsel Bubut As', 'Part Pagar Besi'],
                'is_published' => true,
                'published_at' => now()->subDays(11),
                'views'        => 1090,
                'author'       => 'Tim PT Borneo Iban Jaya Perkasa',
                'meta_title'   => 'Tips Memilih Bracket TV, Bracket AC & Engsel Bubut As Awet | PT BIJP',
                'meta_desc'    => 'Panduan memilih Bracket TV Dinding, Bracket AC outdoor, dan Engsel Bubut As yang kuat dan tahan lama dari PT Borneo Iban Jaya Perkasa.',
                'meta_keywords'=> 'bracket tv dinding, bracket ac outdoor, engsel bubut as, part pagar besi',
                'show_toc'     => false,
                'faqs'         => [],
                'content'      => '<p>Barang-barang seperti <strong>Bracket TV Dinding</strong>, <strong>Bracket AC</strong>, atau <strong>Engsel Bubut As</strong> sering dianggap sepele sampai akhirnya melengkung, berkarat, atau patah saat menahan beban. Padahal, selisih harga sedikit untuk kualitas besi yang lebih baik jauh lebih aman.</p>'
                    . '<h2>1. Cek Ketebalan Plat &amp; Titik Tekukan</h2>'
                    . '<p>Untuk <strong>Bracket AC</strong> dan <strong>Bracket TV</strong>, pastikan plat besi cukup tebal dan sudut tekukannya presisi sehingga beban unit terbagi rata ke dinding.</p>'
                    . '<h2>2. Pilih Engsel Bubut As untuk Pintu &amp; Pagar Berat</h2>'
                    . '<p>Pintu gerbang besi yang berat butuh <strong>Engsel Bubut As</strong> yang putarannya presisi agar pintu tidak turun atau seret setelah beberapa bulan pemakaian.</p>'
                    . '<p>Seluruh produk konstruksi &amp; bracket PT BIJP tersedia untuk pembelian grosir maupun satuan dan siap kirim ke seluruh Indonesia.</p>',
            ],
            [
                'title'        => 'Dari Kunci Busi 2-Tak hingga Grill Speaker: Ragam Produksi Custom di Waru, Sidoarjo',
                'slug'         => 'ragam-produksi-custom-dari-kunci-busi-hingga-grill-speaker-pt-bijp',
                'excerpt'      => 'Punya desain komponen logam sendiri? Mulai dari part otomotif, aksesoris box sound system, hingga komponen industri bisa dipesan custom di PT Borneo Iban Jaya Perkasa.',
                'category'     => 'Custom Produk',
                'tags'         => ['Custom Produk', 'Grill Speaker', 'Kunci Busi', 'Sidoarjo'],
                'is_published' => true,
                'published_at' => now()->subDays(14),
                'views'        => 910,
                'author'       => 'Tim Produksi PT BIJP',
                'meta_title'   => 'Layanan Produksi Custom Logam Waru Sidoarjo | PT Borneo Iban Jaya Perkasa',
                'meta_desc'    => 'PT Borneo Iban Jaya Perkasa menerima pesanan custom produk logam mulai dari komponen otomotif, grill speaker, hingga part industri seluruh Indonesia.',
                'meta_keywords'=> 'custom produk logam, grill speaker, terminal salon, kunci busi 2 tak, sidoarjo',
                'show_toc'     => false,
                'faqs'         => [
                    [
                        'q' => 'Bagaimana alur pemesanan custom produk di PT Borneo Iban Jaya Perkasa?',
                        'a' => 'Anda dapat mengirimkan contoh barang, sketsa ukuran, atau gambar kerja ke tim kami via WhatsApp 0812-5989-6884 atau datang ke Jl. Ngingas Selatan No.31, Waru, Sidoarjo untuk diskusi spesifikasi dan penawaran harga.',
                    ],
                ],
                'content'      => '<p>Kebutuhan tiap usaha berbeda-beda. Ada bengkel audio yang butuh <strong>Grill Speaker</strong> dan <strong>Terminal Salon</strong> dengan ukuran tertentu, ada pula usaha otomotif yang membutuhkan <strong>Kunci Busi Motor 2-Tak</strong> atau <strong>Pangkon Plat Nomor</strong> dengan spesifikasi khusus.</p>'
                    . '<h2>Fleksibel Sesuai Kebutuhan Anda</h2>'
                    . '<p>Di <strong>PT Borneo Iban Jaya Perkasa</strong>, selain memproduksi lini produk standar yang siap kirim, kami juga menerima <strong>pesanan produk custom</strong> sesuai syarat dan ketentuan. Tim kami akan membantu mengecek kelayakan produksi agar hasilnya presisi dan tetap ekonomis.</p>'
                    . '<p>Tertarik berdiskusi? Hubungi kami di <strong>(031) 8559-7449</strong>, WhatsApp <strong>0812-5989-6884</strong>, atau email <strong>pt.borneoibanjayaperkasa@gmail.com</strong>.</p>',
            ],
        ];

        foreach ($articles as $art) {
            Article::create($art);
        }

        $this->command->info('[OK] PjeArticleSeeder: 6 artikel terbaru PT Borneo Iban Jaya Perkasa berhasil dibuat.');
    }
}

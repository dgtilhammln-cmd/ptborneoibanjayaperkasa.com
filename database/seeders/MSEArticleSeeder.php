<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Article;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class MSEArticleSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Takedown all legacy articles ──────────────────────────
        DB::table('articles')->delete();

        // ── 2. Update page management settings for Articles ───────────
        $settings = [
            ['key' => 'page_article_hero_label',        'value' => 'INFORMASI & TEKNIS',                                                    'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_article_hero_title',        'value' => 'Wawasan & Artikel Maintenance Transformator',                           'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_article_hero_desc',         'value' => 'Pelajari panduan teknis purifikasi oli trafo, prosedur testing & commissioning gardu induk, standar pengujian laboratorium, dan K3 kelistrikan dari PT. Mardika Sarana Engineering.', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_label',  'value' => 'KONSULTASI TEKNIS',                                                     'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_title',  'value' => 'Butuh Layanan Maintenance Trafo?',                                      'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_desc',   'value' => 'Tim engineer PT. Mardika Sarana Engineering siap membantu perawatan, filtrasi oli trafo online tanpa downtime, dan pengujian gardu induk di lokasi Anda.', 'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_btn_text','value' => 'Hubungi Tim Engineering',                                             'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_side_card_btn_url', 'value' => '/contact',                                                             'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_cta_label',        'value' => 'KONSULTASI GRATIS',                                                     'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_cta_title',        'value' => 'Optimalkan Keandalan Trafo & Gardu Induk Fasilitas Anda',               'type' => 'text', 'group' => 'page_hero'],
            ['key' => 'page_articles_cta_desc',         'value' => 'Hubungi teknisi spesialis PT. Mardika Sarana Engineering untuk survei lapangan, pengujian minyak trafo, atau estimasi biaya perawatan komprehensif.', 'type' => 'text', 'group' => 'page_hero'],
        ];

        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], array_merge($s, ['created_at' => now(), 'updated_at' => now()]));
        }

        // ── 3. Seed authoritative MSE Articles ───────────────────────
        $articles = [
            [
                'title'        => 'Panduan Lengkap Purifikasi & Filtrasi Minyak Trafo: Metode Online Tanpa Downtime',
                'slug'         => 'panduan-lengkap-purifikasi-filtrasi-minyak-trafo-online',
                'excerpt'      => 'Pelajari pentingnya purifikasi dan filtrasi minyak transformator secara berkala, standar uji tegangan tembus JIS C2101, serta keunggulan teknologi High Vacuum Oil Purifier online tanpa mematikan operasional pabrik.',
                'category'     => 'Perawatan Trafo',
                'tags'         => ['Minyak Trafo', 'Purifikasi Trafo', 'Filtrasi Minyak', 'High Vacuum', 'Preventive Maintenance'],
                'is_published' => true,
                'published_at' => now()->subDays(2),
                'views'        => 342,
                'author'       => 'Tim Engineering PT. Mardika Sarana Engineering',
                'meta_title'   => 'Panduan Purifikasi & Filtrasi Minyak Trafo Online | PT. MSE',
                'meta_desc'    => 'Panduan teknis filtrasi minyak transformator online tanpa downtime menggunakan High Vacuum Oil Purifier KATO & SANMI berstandar JIS C2101 dan ASTM D1533.',
                'meta_keywords'=> 'purifikasi minyak trafo, filtrasi minyak trafo, oli trafo online, high vacuum oil purifier, kato, sanmi, perawatan trafo surabaya',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Apakah proses filtrasi minyak trafo harus mematikan aliran listrik (downtime)?',
                        'a' => 'Tidak harus. PT. Mardika Sarana Engineering memiliki armada High Vacuum Oil Purifier tipe Hot Line (seperti SANMI LRS-210DH) dan sistem pompa vakum modern yang memungkinkan proses purifikasi dan sirkulasi minyak dilakukan secara online dalam kondisi trafo tetap beroperasi tanpa menghentikan jalur produksi.',
                    ],
                    [
                        'q' => 'Berapa standar nilai tegangan tembus (dielectric breakdown) minyak trafo yang baik?',
                        'a' => 'Berdasarkan standar JIS C2101 dan IEC 60156, minyak trafo baru atau setelah dipurifikasi idealnya memiliki nilai tegangan tembus di atas 50-60 kV per 2.5 mm gap. Untuk trafo operasional, tegangan tembus tidak boleh dibiarkan turun di bawah 30 kV.',
                    ],
                    [
                        'q' => 'Berapa lama interval waktu yang disarankan untuk purifikasi minyak trafo?',
                        'a' => 'Uji rutin kualitas minyak (tegangan tembus dan kadar air) dianjurkan setiap 6 hingga 12 bulan sekali. Proses purifikasi dilakukan segera jika hasil pengujian laboratorium menunjukkan peningkatan kadar air di atas 25-30 ppm atau penurunan nilai dielektrik.',
                    ],
                ],
                'cta_button'   => [
                    'text' => 'Konsultasi Purifikasi Trafo',
                    'url'  => '/contact',
                    'type' => 'url',
                ],
                'content'      => '<p>Minyak isolasi transformator (insulating oil) memiliki dua fungsi vital yang menentukan kelangsungan hidup trafo daya maupun distribusi: sebagai <strong>media dielektrik isolasi</strong> antarlilitan tegangan tinggi dan sebagai <strong>fluida pendingin</strong> untuk mentransfer panas internal inti besi ke dinding tangki dan radiator. Namun, seiring waktu dan beban operasional berat, kualitas minyak terus terdegradasi.</p>

<h2>Pentingnya Kualitas Minyak Isolasi pada Transformator Daya & Distribusi</h2>
<p>Kualitas dielektrik minyak transformator yang prima adalah benteng pertahanan utama terhadap bahaya busur api (arcing) dan korsleting antarfasa. Ketika minyak mengalami degradasi, kemampuan isolasinya anjlok, meningkatkan risiko *breakdown* yang berujung pada ledakan tangki trafo dan kerugian finansial bernilai miliaran rupiah bagi industri.</p>

<h2>Penyebab Utama Penurunan Kualitas Minyak Trafo</h2>
<p>Ada beberapa faktor eksternal dan internal yang mempercepat kerusakan karakteristik minyak isolasi trafo:</p>
<h3>1. Kontaminasi Kelembapan dan Air (Moisture Ingress)</h3>
<p>Kelembapan dapat masuk melalui sistem pernapasan trafo (silica gel breather yang jenuh) atau hasil sampingan dari proses degradasi termal kertas isolasi selulosa. Peningkatan kelembapan dari 10 ppm menjadi 30 ppm dapat menurunkan kekuatan dielektrik minyak hingga lebih dari 50% serta mempercepat pembusukan kertas isolasi secara eksponensial.</p>
<h3>2. Oksidasi dan Pembentukan Sludge (Lumpur)</h3>
<p>Paparan oksigen pada suhu tinggi memicu reaksi oksidasi yang menghasilkan senyawa asam dan endapan padat (sludge). Sludge ini mengendap pada sirip pendingin dan celah lilitan, menghalangi sirkulasi konveksi minyak dan menyebabkan *hotspot* berbahaya.</p>
<h3>3. Gas Terlarut Akibat Corona dan Electrical Arcing</h3>
<p>Pelepasan muatan listrik lokal (partial discharge) dan panas berlebih memecah molekul hidrokarbon minyak menjadi gas-gas yang mudah terbakar seperti hidrogen, metana, etilena, dan asetilena.</p>

<h2>Metode Purifikasi Online: Mengapa Memilih Proses Tanpa Downtime?</h2>
<p>Sejak tahun 1995, <strong>PT. Mardika Sarana Engineering (MSE)</strong> telah melayani perawatan dan filtrasi lebih dari 500 unit transformator di 300 perusahaan ternama di seluruh Indonesia. Bagi industri manufaktur modern, pembangkit listrik, dan smelter, mematikan trafo selama berhari-hari (shutdown/downtime) untuk perbaikan menimbulkan kerugian operasional yang luar biasa besar.</p>
<p>Solusi unggulan kami adalah metode <strong>Online Purification (Hot Line Process)</strong>. Menggunakan mesin purifikasi khusus bersistem isolasi terintegrasi, minyak trafo disirkulasikan keluar trafo, melalui tahapan pemanasan terkendali, ruang degassing vakum tinggi bertingkat, dan filter mikro mikronik, lalu dikembalikan ke trafo dalam keadaan kering dan murni-semuanya dilakukan saat trafo berbeban penuh tanpa interupsi aliran listrik.</p>

<h2>Standar Pengujian Laboratorium Minyak Trafo (JIS & ASTM)</h2>
<p>Setiap proses pemeliharaan minyak di PT. Mardika Sarana Engineering diverifikasi melalui uji laboratorium berstandar internasional:</p>
<h3>Uji Tegangan Tembus (Dielectric Breakdown JIS C2101 / IEC 60156)</h3>
<p>Pengujian dilakukan menggunakan alat uji otomatis <em>Megger OTS60SX / OTS80PB</em> dan <em>Schleich Porta-test 100A-2</em> untuk mengukur batas tegangan tembus minyak dalam kilovolt (kV).</p>
<h3>Uji Kadar Air Karl Fischer (ASTM D1533)</h3>
<p>Mengukur kandungan air terlarut secara mikroskopis (ppm) dengan instrumen titrasi presisi <em>Mettler Toledo C30</em> dan <em>Megger KF875</em>.</p>
<h3>Analisis Gas Terlarut (DGA ASTM D2945)</h3>
<p>Menganalisis jenis dan kuantitas gas terlarut menggunakan instrumen kromatografi gas <em>Shimadzu Gas Analysis PPM Test</em>.</p>

<h2>Peralatan Modern High Vacuum Purifier Milik Sendiri PT. MSE</h2>
<p>Keunggulan utama PT. MSE terletak pada kepemilikan armada peralatan modern milik sendiri yang selalu terkalibrasi berkala:</p>
<ul>
    <li><strong>KATO High Vacuum Oil Purifier:</strong> Kapasitas 500 L/jam (KLVC-1AXC-A), 1.000 L/jam (KLVC-2AXC), 4.000 L/jam (KLVC-4AXC), dan 6.000 L/jam (KLVC-5AXC-II).</li>
    <li><strong>SANMI High Vacuum Oil Purifier:</strong> Kapasitas 6.000 L/jam tipe VSD-6000 dan tipe Hot Line LRS-210DH.</li>
    <li><strong>Shinkofoku Vacuum Pump Set:</strong> Kapasitas 1.500 hingga 20.000 L/menit (tipe SR-37BII & Booster).</li>
    <li><strong>Musthane & Pronal Flexible Storage Tanks:</strong> Kapasitas 25.000 hingga 35.000 liter untuk penampungan minyak bersih yang steril.</li>
</ul>

<h2>Kesimpulan & Solusi dari PT. Mardika Sarana Engineering</h2>
<p>Menjaga kemurnian minyak trafo adalah investasi preventif paling efektif untuk memperpanjang usia aset trafo industri hingga lebih dari 30 tahun. Percayakan pemeliharaan trafo Anda kepada PT. Mardika Sarana Engineering untuk layanan yang andal, efisien, aman, dan tanpa downtime.</p>',
            ],

            [
                'title'        => 'Uji DGA (Dissolved Gas Analysis) dan Analisis Kadar Air: Deteksi Dini Kerusakan Trafo',
                'slug'         => 'uji-dga-dissolved-gas-analysis-kadar-air-minyak-trafo',
                'excerpt'      => 'Bagaimana uji DGA (ASTM D2945) dan uji kadar air Karl Fischer (ASTM D1533) dapat mendeteksi gejala overheating, corona, dan arcing sebelum terjadi ledakan atau kegagalan fatal pada transformator.',
                'category'     => 'Pengujian & Diagnostik',
                'tags'         => ['Uji DGA', 'Dissolved Gas Analysis', 'ASTM D2945', 'Karl Fischer', 'Diagnostik Trafo'],
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'views'        => 285,
                'author'       => 'Tim Laboratorium PT. Mardika Sarana Engineering',
                'meta_title'   => 'Uji DGA & Analisis Kadar Air Minyak Trafo | PT. MSE',
                'meta_desc'    => 'Deteksi dini gejala kerusakan trafo dengan uji DGA (ASTM D2945) dan kadar air Karl Fischer ASTM D1533 menggunakan instrumen laboratorium presisi tinggi.',
                'meta_keywords'=> 'uji dga trafo, dissolved gas analysis, uji kadar air trafo, karl fischer astm d1533, astm d2945, duval triangle, laboratorium trafo',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Mengapa gas terlarut bisa muncul di dalam minyak trafo?',
                        'a' => 'Ketika transformator mengalami stres termal berlebih atau stres elektrik (seperti busur api kecil, percikan, atau partial discharge), ikatan kimia hidrokarbon minyak transformator dan kertas isolasi selulosa akan terurai menjadi gas-gas ringan yang larut dalam minyak.',
                    ],
                    [
                        'q' => 'Apa bedanya uji tegangan tembus biasa dengan uji DGA?',
                        'a' => 'Uji tegangan tembus hanya mengukur kekuatan dielektrik fisik minyak terhadap percikan listrik sesaat. Sedangkan uji DGA menganalisis gas terlarut secara mikroskopis (satuan ppm) untuk mengetahui riwayat dan jenis gangguan internal yang sedang berkembang di dalam inti dan belitan trafo.',
                    ],
                    [
                        'q' => 'Metode interpretasi apa yang digunakan untuk membaca hasil DGA?',
                        'a' => 'PT. MSE menerapkan standar internasional IEEE C57.104, IEC 60599, serta metode grafis Duval Triangle dan Dornenburg / Rogers Ratios untuk mengidentifikasi kategori gangguan (overheating suhu rendah/tinggi, partial discharge, atau busur api aktif).',
                    ],
                ],
                'cta_button'   => [
                    'text' => 'Jadwalkan Uji DGA Trafo',
                    'url'  => '/contact',
                    'type' => 'url',
                ],
                'content'      => '<p>Di dunia rekayasa kelistrikan tegangan tinggi, pengujian <strong>Dissolved Gas Analysis (DGA)</strong> sering diibaratkan sebagai "pemeriksaan sampel darah" bagi transformator. Melalui analisis komposisi dan konsentrasi gas yang terlarut di dalam minyak isolasi, engineer dapat mengetahui gejala gangguan internal jauh sebelum trafo menunjukkan indikasi fisik atau mengalami kerusakan fatal.</p>

<h2>Mengenal Uji DGA (Dissolved Gas Analysis) sebagai Alat Diagnostik Utama</h2>
<p>Dalam kondisi operasi normal, transformator hanya menghasilkan sedikit gas akibat penuaan alami. Namun, ketika timbul gangguan elektrik atau termal lokal (seperti *hotspot* pada sambungan lilitan, pelepasan muatan parsial, atau percikan api), suhu lokal yang melonjak akan mengurai rantai molekul hidrokarbon minyak dan serat selulosa kertas isolasi menjadi gas-gas hidrokarbon ringan yang terlarut.</p>

<h2>Jenis Gas Kunci (Key Gases) dan Indikasi Kerusakan Transformator</h2>
<p>Berdasarkan standar <strong>ASTM D2945</strong> dan <strong>IEEE C57.104</strong>, terdapat gas-gas kunci yang memiliki korelasi langsung terhadap jenis kerusakan tertentu:</p>
<h3>1. Hidrogen (H2) - Gejala Corona dan Partial Discharge</h3>
<p>Hidrogen terbentuk akibat stres elektrik berintensitas rendah, seperti korona (corona discharge) atau partial discharge di dalam rongga isolasi padat atau gelembung udara dalam minyak.</p>
<h3>2. Metana (CH4) & Etana (C2H6) - Gejala Thermal Overheating Rendah</h3>
<p>Gas-gas ini menjadi indikator adanya panas berlebih pada rentang suhu 150°C hingga 300°C, yang umumnya disebabkan oleh sirkulasi pendingin yang tersumbat atau beban lebih ringan yang berlangsung lama.</p>
<h3>3. Etilena (C2H4) - Gejala Thermal Overheating Suhu Tinggi (>700°C)</h3>
<p>Etilena menunjukkan adanya titik panas lokal bersuhu sangat tinggi (di atas 700°C), misalnya pada kontak tap changer yang longgar, sambungan konduktor yang kendor, atau arus sirkulasi eddy pada inti besi.</p>
<h3>4. Asetilena (C2H2) - Gejala Electrical Arcing / Busur Api Listrik</h3>
<p>Asetilena adalah gas yang paling kritis dan berbahaya. Gas ini hanya terbentuk pada temperatur ekstrem di atas 700°C - 1000°C akibat loncatan busur api listrik (electrical arcing). Kemunculan asetilena mengindikasikan bahaya darurat yang membutuhkan penanganan segera.</p>
<h3>5. Karbon Monoksida (CO) & Dioksida (CO2) - Degradasi Kertas Isolasi Selulosa</h3>
<p>Gas karbon terbentuk saat kertas isolasi padat mengalami penuaan atau *overheating*. Rasio CO2/CO yang berada di bawah angka 3 mengindikasikan dekomposisi isolasi padat yang parah.</p>

<h2>Analisis Kadar Air (Water Content) dengan Metode Karl Fischer (ASTM D1533)</h2>
<p>Air di dalam minyak transformator bersifat destruktif. Metode titrasi <strong>Karl Fischer Coulometric (ASTM D1533)</strong> digunakan untuk menentukan kadar air hingga ketelitian 1 ppm. Kadar air di atas 25 ppm pada trafo tegangan menengah dan di atas 15 ppm pada trafo tegangan tinggi dapat menurunkan kekuatan dielektrik secara signifikan dan memicu pembentukan gelembung uap air yang menyebabkan *flashover*.</p>

<h2>Interpretasi Hasil Uji Laboratorium dan Tindakan Perbaikan</h2>
<p>PT. Mardika Sarana Engineering mengombinasikan metode rasio gas IEC 60599 dan grafis <strong>Duval Triangle</strong> untuk memetakan kondisi trafo ke dalam zona:</p>
<ul>
    <li><strong>PD (Partial Discharge):</strong> Pelepasan muatan pada rongga dielektrik.</li>
    <li><strong>T1, T2, T3 (Thermal Fault):</strong> Gangguan termal suhu rendah, menengah, hingga tinggi (>700°C).</li>
    <li><strong>D1 & D2 (Discharges of Low & High Energy):</strong> Percikan api listrik kecil hingga busur api daya tinggi.</li>
</ul>

<h2>Dukungan Laboratorium dan Peralatan Canggih PT. Mardika Sarana Engineering</h2>
<p>Laboratorium pengujian PT. MSE dilengkapi dengan instrumen mutakhir milik sendiri:</p>
<ul>
    <li><strong>Shimadzu Gas Analysis PPM Test:</strong> Kromatografi gas akurasi tinggi untuk deteksi gas terlarut dalam ppm.</li>
    <li><strong>Mettler Toledo C30 & Megger KF875:</strong> Instrumen titrasi kadar air Karl Fischer presisi tinggi.</li>
    <li><strong>SANMI Total Acid Value Kit (P-TAV):</strong> Pengukur nilai keasaman (acid value) minyak.</li>
    <li><strong>Megger OTS80PB & Schleich 100A-2:</strong> Pengujian tegangan tembus otomatis hingga 80-100 kV.</li>
</ul>

<h2>Kesimpulan: Menghindari Kegagalan Katastropik dengan Monitoring Berkala</h2>
<p>Melakukan uji DGA dan kadar air secara berkala (minimal 1 tahun sekali) adalah langkah preventif paling cerdas untuk mendeteksi potensi bahaya sebelum terjadi kerusakan katastropik yang merugikan operasional fasilitas Anda.</p>',
            ],

            [
                'title'        => 'Testing & Commissioning Gardu Induk: Prosedur Pengujian Power Transformer & Circuit Breaker',
                'slug'         => 'testing-commissioning-gardu-induk-power-transformer-circuit-breaker',
                'excerpt'      => 'Prosedur komprehensif testing dan commissioning peralatan gardu induk tegangan menengah dan tegangan tinggi (TM/TT) sesuai standar IEC dan IEEE menggunakan Omicron, Megger, dan Circuit Breaker Analyzer.',
                'category'     => 'Testing & Commissioning',
                'tags'         => ['Testing Commissioning', 'Gardu Induk', 'Circuit Breaker', 'Relay Proteksi', 'Omicron'],
                'is_published' => true,
                'published_at' => now()->subDays(8),
                'views'        => 412,
                'author'       => 'Tim Testing & Commissioning PT. Mardika Sarana Engineering',
                'meta_title'   => 'Testing & Commissioning Gardu Induk & Trafo | PT. MSE',
                'meta_desc'    => 'Layanan pengujian gardu induk, power transformer, circuit breaker analyzer, dan relay proteksi bersertifikat dengan instrumen Omicron, Megger, dan ISA.',
                'meta_keywords'=> 'testing commissioning gardu induk, uji power transformer, circuit breaker analyzer, omicron cpc 100, omicron cmc 356, relay proteksi, pmt',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Apa tujuan dilakukannya pengujian rasio belitan (TTR) pada trafo?',
                        'a' => 'Uji TTR bertujuan memverifikasi kesesuaian rasio lilitan primer dan sekunder pada seluruh posisi tap changer, mendeteksi lilitan yang terhubung singkat (short-turn), serta memastikan trafo siap dibebani secara seimbang.',
                    ],
                    [
                        'q' => 'Mengapa PT. MSE mengutamakan instrumen milik sendiri seperti Omicron CPC-100 dan CMC-356?',
                        'a' => 'Kepemilikan armada alat uji modern sendiri memastikan seluruh alat terkalibrasi secara berkala, jadwal mobilisasi proyek jauh lebih cepat tanpa ketergantungan sewa pihak ketiga, dan biaya pengujian lebih kompetitif untuk klien.',
                    ],
                    [
                        'q' => 'Standar apa saja yang menjadi acuan pengujian testing & commissioning?',
                        'a' => 'Seluruh pengujian dilaksanakan mengacu pada standar internasional IEC (International Electrotechnical Commission), IEEE, standar nasional PUIL, serta standar PLN (SPLN).',
                    ],
                ],
                'cta_button'   => [
                    'text' => 'Request Jasa Testing & Commissioning',
                    'url'  => '/contact',
                    'type' => 'url',
                ],
                'content'      => '<p>Gardu Induk (Substation) adalah simpul krusial dalam sistem transmisi dan distribusi tenaga listrik. Sebelum sebuah gardu induk atau transformator daya baru dialiri arus listrik (energize), atau setelah dilakukan pemeliharaan besar (overhaul), tahapan <strong>Testing & Commissioning</strong> wajib dilaksanakan secara menyeluruh guna memastikan setiap komponen beroperasi aman, andal, dan sesuai parameter desain teknis.</p>

<h2>Pentingnya Testing dan Commissioning Sebelum Pengoperasian Gardu Induk</h2>
<p>Proses komisioning mengeliminasi kesalahan instalasi, memverifikasi keselarasan sistem proteksi, serta memastikan peralatan primer dan sekunder mampu menahan stres kelistrikan pada saat kondisi beban puncak maupun ketika terjadi gangguan hubung singkat (short circuit).</p>

<h2>Tahapan Utama Pengujian Power Transformer</h2>
<p>Transformator daya merupakan aset bernilai tertinggi di dalam switchyard. PT. Mardika Sarana Engineering melaksanakan serangkaian uji diagnostik kelistrikan berstandar IEC/IEEE:</p>
<h3>1. Uji Rasio Belitan (Transformer Turn Ratio - TTR)</h3>
<p>Menggunakan <em>Megger TTRTM100 Single-Pass</em> untuk memverifikasi akurasi rasio transformasi tegangan pada setiap posisi tap changer kumparan primer dan sekunder, sekaligus mengidentifikasi cacat hubungan singkat antarlilitan.</p>
<h3>2. Uji Tahanan Isolasi (Insulation Resistance) & Indeks Polarisasi (PI)</h3>
<p>Pengujian dilakukan menggunakan <em>Kyoritsu HV Insulation Tester 3125A</em> dan <em>Megabrass MI 20kV</em> untuk mengukur resistansi dielektrik isolasi kumparan terhadap ground dan antarfasa serta menentukan rasio penyerapan dielektrik (Polarization Index).</p>
<h3>3. Uji Tangen Delta / Power Factor (Tettex MIDAS 2881)</h3>
<p>Pengujian Tangen Delta mengukur faktor disipasi dielektrik isolasi belitan dan bushing trafo untuk mendeteksi kontaminasi air, penuaan isolasi, atau degradasi material sebelum terjadi tembus listrik.</p>
<h3>4. Frequency Response Analysis (FRA) dengan Omicron Franalyzer</h3>
<p>Menggunakan <em>Omicron Franalyzer FR285K</em> untuk mendeteksi deformasi mekanis atau pergeseran fisik pada susunan belitan inti trafo yang diakibatkan oleh benturan transportasi atau gaya elektromagnetik saat terjadi hubung singkat berat.</p>

<h2>Pengujian Circuit Breaker (Pemutus Tenaga - PMT) dan Kontak</h2>
<p>Pemutus tenaga (Circuit Breaker) bertugas memutus arus gangguan dalam hitungan milidetik. Kegagalan operasi PMT dapat memicu ledakan gardu induk yang fatal.</p>
<h3>Analisis Waktu Kontak (Timing Test) dengan Circuit Breaker Analyzer</h3>
<p>Menggunakan <em>ISA Digital Circuit Breaker Analyzer CBA-1000</em> dan <em>Vanguard CT3500</em>, tim kami menguji waktu kontak buka (trip), tutup (close), serta ketidakserempakan fasa (pole discrepancy) dalam toleransi waktu milidetik.</p>
<h3>Uji Tahanan Kontak Dinamis (Micro-Ohmmeter)</h3>
<p>Mengukur nilai resistansi kontak utama PMT menggunakan <em>ISA T3000 High I DC</em> untuk memastikan tidak ada hambatan kontak berlebih yang dapat menimbulkan *hotspot* berbahaya saat dialiri arus beban nominal.</p>

<h2>Verifikasi Sistem Relay Proteksi: Primary & Secondary Injection</h2>
<p>Relay proteksi adalah "otak" pengaman gardu induk. PT. MSE melakukan verifikasi kurva karakteristik proteksi arus lebih (Overcurrent), gangguan tanah (Ground Fault), dan differensial menggunakan instrumen kelas dunia:</p>
<ul>
    <li><strong>Omicron CPC-100:</strong> Alat uji primary injection multifungsi untuk pengujian Current Transformer (CT), Potential Transformer (PT), dan tahanan kontak.</li>
    <li><strong>Omicron CMC-356:</strong> Generator uji sekunder 6 fasa presisi tinggi untuk komisioning seluruh jenis relay proteksi numerik modern.</li>
    <li><strong>Omicron CPCR-500:</strong> Compensating reactor untuk pengujian beban kapasitas tinggi.</li>
</ul>

<h2>Peralatan Milik Sendiri PT. Mardika Sarana Engineering untuk Efisiensi Proyek</h2>
<p>Kepemilikan instrumen pengujian modern milik sendiri memberikan keunggulan kompetitif bagi klien kami: waktu mobilisasi cepat, kalibrasi berkala yang terjamin, serta efisiensi biaya tanpa margin sewa pihak ketiga.</p>

<h2>Standar Internasional IEC & IEEE yang Diterapkan</h2>
<p>Semua laporan hasil pengujian dan komisioning disusun secara komprehensif mengacu pada standar IEC 60076 (Power Transformers), IEC 62271 (High-voltage switchgear and controlgear), IEEE C57, serta regulasi kelistrikan PLN (SPLN).</p>',
            ],

            [
                'title'        => 'Perbandingan Gardu Induk Konvensional (AIS) vs Gas Insulated Substation (GIS) untuk Fasilitas Industri',
                'slug'         => 'perbandingan-gardu-induk-ais-vs-gis-sf6-fasilitas-industri',
                'excerpt'      => 'Analisis mendalam perbedaan gardu induk konvensional (AIS) dengan Gas Insulated Substation (GIS) berinsulasi gas SF6 dari segi kebutuhan lahan, keandalan, proteksi lingkungan, dan biaya siklus hidup.',
                'category'     => 'Konstruksi Kelistrikan',
                'tags'         => ['Gardu Induk', 'GIS SF6', 'AIS Konvensional', 'Konstruksi Listrik', 'Substation'],
                'is_published' => true,
                'published_at' => now()->subDays(12),
                'views'        => 319,
                'author'       => 'Tim Rekayasa Kelistrikan PT. Mardika Sarana Engineering',
                'meta_title'   => 'Perbandingan Gardu Induk AIS vs GIS SF6 | PT. MSE',
                'meta_desc'    => 'Pelajari perbandingan teknis gardu induk AIS konvensional dan GIS gas SF6 untuk fasilitas industri. Efisiensi lahan, keandalan, dan konstruksi terintegrasi.',
                'meta_keywords'=> 'gardu induk ais, gardu induk gis, gas sf6, switchyard, metal enclosed switchgear, konstruksi gardu induk, sutt, pt mse',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Kapan fasilitas industri sebaiknya memilih Gardu Induk GIS dibanding AIS?',
                        'a' => 'GIS sangat direkomendasikan jika area lahan industri sangat terbatas (misal di kawasan perkotaan atau pelabuhan), lingkungan sekitar memiliki kadar polusi atau salinitas garam laut tinggi yang menyebabkan flashover pada isolator terbuka, atau membutuhkan keandalan suplai 24/7 tanpa risiko gangguan fauna.',
                    ],
                    [
                        'q' => 'Berapa persen efisiensi lahan yang didapat dengan menggunakan GIS?',
                        'a' => 'Sistem GIS dapat menghemat 70% hingga 85% luas area lahan dibandingkan switchyard AIS konvensional pada tingkat tegangan yang sama (misal 150 kV), karena gas SF6 memiliki kekuatan dielektrik jauh lebih tinggi dibanding udara bebas.',
                    ],
                    [
                        'q' => 'Apakah PT. MSE melayani konstruksi kedua jenis gardu induk tersebut?',
                        'a' => 'Ya, PT. Mardika Sarana Engineering melayani konstruksi terintegrasi untuk Gardu Induk Konvensional (AIS) maupun Gas Insulated Substation (GIS), mulai dari pekerjaan sipil gedung kontrol, instalasi mekanikal-elektrikal, hingga pengujian dan komisioning.',
                    ],
                ],
                'cta_button'   => [
                    'text' => 'Konsultasi Konstruksi Gardu Induk',
                    'url'  => '/contact',
                    'type' => 'url',
                ],
                'content'      => '<p>Pertumbuhan fasilitas industri berskala besar seperti pabrik manufaktur, smelter pengolahan mineral, data center, dan kawasan petrokimia menuntut pasokan energi listrik tegangan tinggi (70 kV hingga 150 kV atau lebih) yang stabil tanpa kedip. Pemilihan tipe gardu induk-apakah <strong>Air Insulated Substation (AIS)</strong> atau <strong>Gas Insulated Substation (GIS)</strong>-adalah salah satu keputusan rekayasa paling strategis dalam tahap perencanaan fasilitas.</p>

<h2>Tantangan Kebutuhan Daya Listrik Industri Modern</h2>
<p>Keterbatasan ketersediaan lahan, polusi lingkungan industri yang agresif, serta tuntutan keandalan operasi 24 jam non-stop menuntut pertimbangan cermat antara modal investasi awal (Capex) dengan biaya operasional dan pemeliharaan jangka panjang (Opex).</p>

<h2>Mengenal Gardu Induk Konvensional (Air Insulated Substation - AIS)</h2>
<p>Gardu Induk AIS menggunakan udara bebas atmosfer sebagai media isolasi antarkonduktor bertegangan dan terhadap bumi.</p>
<h3>Kelebihan AIS</h3>
<ul>
    <li>Biaya investasi peralatan awal umumnya lebih rendah dibanding teknologi GIS.</li>
    <li>Inspeksi visual komponen dapat dilakukan langsung di area switchyard terbuka.</li>
    <li>Penggantian komponen individual (seperti isolator atau arrester) relatif lebih fleksibel.</li>
</ul>
<h3>Keterbatasan AIS</h3>
<ul>
    <li>Membutuhkan lahan switchyard yang sangat luas untuk memenuhi jarak aman (clearance distance) udara bebas.</li>
    <li>Rentan terhadap kontaminasi lingkungan: garam laut di area pesisir, debu kimia industri, serta kelembapan tinggi yang memicu timbulnya <em>flashover</em> pada isolator.</li>
    <li>Rentan terhadap gangguan eksternal seperti sambaran petir langsung dan binatang liar (burung, ular).</li>
</ul>

<h2>Mengenal Gas Insulated Substation (GIS) Berteknologi Gas SF6</h2>
<p>Gas Insulated Substation (GIS) mengintegrasikan seluruh peralatan primer switchyard (Circuit Breaker, Disconnector Switch, Busbar, CT, dan PT) di dalam selongsong logam tertutup rapat (metal-enclosed) bertekanan gas Sulfur Hexafluoride (SF6).</p>
<h3>Keunggulan GIS: Efisiensi Lahan Hingga 80%</h3>
<p>Gas SF6 memiliki kekuatan dielektrik sekitar 3 kali lipat dan kemampuan pemadaman busur api listrik 100 kali lebih baik dibandingkan udara atmosfer. Akibatnya, jarak aman antarkonduktor dapat diminimalkan secara drastis, menghemat hingga 80% lahan dan dapat ditempatkan sepenuhnya di dalam gedung tertutup.</p>
<h3>Ketahanan Terhadap Korosi, Polusi Udara, dan Kelembapan</h3>
<p>Karena seluruh komponen aktif tersegel rapat dalam tabung aluminium kedap gas, GIS sepenuhnya kebal terhadap polusi udara, hujan asam, dan udara laut bergaram, menjadikannya pilihan ideal untuk kawasan pesisir dan kawasan industri berat.</p>

<h2>Tabel Perbandingan Teknis AIS vs GIS</h2>
<table style="width:100%; border-collapse:collapse; margin:1.5rem 0; font-size:0.9rem;">
    <thead>
        <tr style="background:#0F172A; color:#ffffff;">
            <th style="padding:10px 14px; border:1px solid #CBD5E1; text-align:left;">Parameter</th>
            <th style="padding:10px 14px; border:1px solid #CBD5E1; text-align:left;">Gardu Induk AIS</th>
            <th style="padding:10px 14px; border:1px solid #CBD5E1; text-align:left;">Gardu Induk GIS</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="padding:8px 14px; border:1px solid #E2E8F0; font-weight:600;">Media Isolasi</td>
            <td style="padding:8px 14px; border:1px solid #E2E8F0;">Udara Atmosfer</td>
            <td style="padding:8px 14px; border:1px solid #E2E8F0;">Gas Sulfur Hexafluoride (SF6)</td>
        </tr>
        <tr style="background:#F8FAFC;">
            <td style="padding:8px 14px; border:1px solid #E2E8F0; font-weight:600;">Kebutuhan Lahan</td>
            <td style="padding:8px 14px; border:1px solid #E2E8F0;">Sangat Luas (100%)</td>
            <td style="padding:8px 14px; border:1px solid #E2E8F0;">Sangat Kompak (15% - 25%)</td>
        </tr>
        <tr>
            <td style="padding:8px 14px; border:1px solid #E2E8F0; font-weight:600;">Penempatan</td>
            <td style="padding:8px 14px; border:1px solid #E2E8F0;">Outdoor Terbuka</td>
            <td style="padding:8px 14px; border:1px solid #E2E8F0;">Indoor atau Outdoor Compact</td>
        </tr>
        <tr style="background:#F8FAFC;">
            <td style="padding:8px 14px; border:1px solid #E2E8F0; font-weight:600;">Sensitivitas Cuaca</td>
            <td style="padding:8px 14px; border:1px solid #E2E8F0;">Tinggi (debu, garam, hujan)</td>
            <td style="padding:8px 14px; border:1px solid #E2E8F0;">Kebal terhadap kondisi cuaca luar</td>
        </tr>
        <tr>
            <td style="padding:8px 14px; border:1px solid #E2E8F0; font-weight:600;">Kebutuhan Maintenance</td>
            <td style="padding:8px 14px; border:1px solid #E2E8F0;">Rutin (pembersihan isolator, dll)</td>
            <td style="padding:8px 14px; border:1px solid #E2E8F0;">Sangat rendah (sealed-for-life)</td>
        </tr>
    </tbody>
</table>

<h2>Pengalaman Konstruksi Gardu Induk Terintegrasi PT. Mardika Sarana Engineering</h2>
<p>PT. Mardika Sarana Engineering (MSE) memiliki pengalaman lebih dari 40 tahun sejak 1982 dalam membangun gardu induk terintegrasi. Layanan kami mencakup pekerjaan sipil pondasi dan gedung kontrol, pemasangan metal enclosure, instalasi circuit breaker, disconnector switch, surge arrester, busbar, panel kontrol, pengisian dan pengujian gas SF6, hingga komisioning akhir bersama PT. PLN (Persero).</p>',
            ],

            [
                'title'        => 'Penerapan Standar K3 dan Sertifikasi ISO (9001, 14001, 45001) pada Pekerjaan Tegangan Tinggi',
                'slug'         => 'penerapan-standar-k3-sertifikasi-iso-pekerjaan-tegangan-tinggi',
                'excerpt'      => 'Bagaimana PT. Mardika Sarana Engineering mengintegrasikan Sistem Manajemen K3 ISO 45001:2018, Mutu ISO 9001:2015, dan Lingkungan ISO 14001:2015 untuk mencapai target Zero Accident dalam proyek transmisi dan trafo tegangan tinggi.',
                'category'     => 'Standar & Keselamatan',
                'tags'         => ['K3 Kelistrikan', 'ISO 45001', 'ISO 9001', 'ISO 14001', 'Zero Accident', 'Tegangan Tinggi'],
                'is_published' => true,
                'published_at' => now()->subDays(16),
                'views'        => 198,
                'author'       => 'Tim K3 & HSE PT. Mardika Sarana Engineering',
                'meta_title'   => 'Standar K3 & Sertifikasi ISO Kelistrikan Tegangan Tinggi | PT. MSE',
                'meta_desc'    => 'Penerapan standar keselamatan kerja K3 ISO 45001, mutu ISO 9001, dan lingkungan ISO 14001 pada proyek transmisi dan pemeliharaan transformator PT. MSE.',
                'meta_keywords'=> 'k3 tegangan tinggi, iso 45001, iso 9001, iso 14001, zero accident, loto listrik, keselamatan kerja trafo, puil 2020',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Bagaimana penanganan limbah minyak trafo yang tidak layak pakai agar tidak mencemari lingkungan?',
                        'a' => 'Sesuai standar ISO 14001:2015 dan regulasi limbah B3 KLHK, minyak trafo bekas yang sudah terdegradasi total ditampung menggunakan tangki khusus (oil storage tank atau flexible tank Pronal/Musthane) dan diserahkan kepada pihak pemanfaat limbah berizin resmi tanpa risiko tumpahan ke tanah.',
                    ],
                    [
                        'q' => 'Apakah seluruh teknisi lapangan PT. MSE telah memiliki sertifikat keahlian resmi?',
                        'a' => 'Ya, setiap engineer dan teknisi lapangan PT. Mardika Sarana Engineering dibekali sertifikasi kompetensi K3 Listrik Kemnaker, sertifikasi AK3 Umum, serta sertifikasi badan usaha ketenagalistrikan yang terdaftar resmi.',
                    ],
                    [
                        'q' => 'Apa lembaga akreditasi yang mengesahkan sertifikasi ISO PT. MSE?',
                        'a' => 'Sertifikasi ISO 9001, ISO 14001, dan ISO 45001 PT. Mardika Sarana Engineering terakreditasi oleh IMAB (International Management Accreditation Board).',
                    ],
                ],
                'cta_button'   => [
                    'text' => 'Hubungi Tim HSE & Safety',
                    'url'  => '/contact',
                    'type' => 'url',
                ],
                'content'      => '<p>Pekerjaan pada infrastruktur kelistrikan Tegangan Menengah (TM) dan Tegangan Tinggi (TT)-seperti transmisi saluran udara (SUTT), kabel bawah tanah (SKTT), maupun pemeliharaan transformator daya gardu induk-adalah aktivitas dengan tingkat risiko ekstrem (*high risk activity*). Sengatan listrik (electrocution), ledakan busur api (*arc flash*), dan bahaya ketinggian menuntut komitmen tanpa kompromi terhadap keselamatan kerja.</p>

<h2>Risiko Ekstrem dalam Pekerjaan Listrik Tegangan Menengah dan Tinggi</h2>
<p>Dalam radius kerja switchyard tegangan tinggi, tegangan induksi elektrostatik dan elektromagnetik selalu hadir bahkan pada peralatan yang telah dipadamkan jika tidak dilakukan pentanahan (*grounding*) yang benar. Kesalahan sekecil apa pun dalam prosedur kerja dapat berakibat fatal bagi keselamatan jiwa dan kerugian aset infrastruktur energi.</p>

<h2>Sistem Manajemen K3 Terintegrasi: Tiga Pilar Sertifikasi ISO (IMAB)</h2>
<p>PT. Mardika Sarana Engineering menerapkan <strong>Integrated Management System (IMS)</strong> yang telah tersertifikasi internasional oleh badan akreditasi IMAB (International Management Accreditation Board):</p>
<h3>1. ISO 9001:2015 - Manajemen Mutu Prosedur Kerja Teknis</h3>
<p>Menjamin bahwa seluruh tahapan desain teknis, pengadaan material, pekerjaan konstruksi kelistrikan, hingga pengujian laboratorium dijalankan mengikuti Standard Operating Procedure (SOP) dan instruksi kerja yang terdokumentasi rapi serta terverifikasi.</p>
<h3>2. ISO 14001:2015 - Pengelolaan Lingkungan dan Penanganan Limbah Minyak Trafo</h3>
<p>Minyak transformator tergolong dalam kategori limbah B3. Penerapan ISO 14001 memastikan tidak ada tumpahan minyak ke tanah selama proses filtrasi dan sirkulasi. Kami menyediakan bak penampung sekunder (bunding), drum standar, serta <em>flexible storage tank</em> tertutup kedap udara.</p>
<h3>3. ISO 45001:2018 - Keselamatan dan Kesehatan Kerja (K3) di Lokasi Berbahaya</h3>
<p>Menetapkan sistem identifikasi bahaya, penilaian risiko (HIRADC), dan mitigasi kecelakaan kerja secara proaktif di setiap lokasi proyek dari Sabang sampai Merauke.</p>

<h2>Prosedur Standar Keselamatan Lapangan (Lockout/Tagout & Grounding)</h2>
<p>Sebelum tim engineer kami menyentuh peralatan bertegangan tinggi di gardu induk, serangkaian prosedur keselamatan wajib diterapkan:</p>
<ul>
    <li><strong>Surat Izin Kerja Aman (Permit to Work - PTW):</strong> Penerbitan izin kerja resmi dengan koordinasi ketat bersama operator instalasi (misal PT. PLN).</li>
    <li><strong>Prosedur LOTO (Lockout / Tagout):</strong> Penguncian fisik sakelar pemisah dan pemasangan tanda peringatan untuk mencegah penyalaan arus listrik tanpa sengaja.</li>
    <li><strong>Verifikasi Tegangan Nol & Pentanahan Portabel:</strong> Memeriksa ketiadaan tegangan menggunakan *High Voltage Detector* yang terkalibrasi, dilanjutkan dengan pemasangan klem *working grounding* portabel di sisi primer dan sekunder.</li>
    <li><strong>Alat Pelindung Diri (APD) Khusus Arc Flash:</strong> Penggunaan pakaian pelindung tahan api bersertifikasi NFPA 70E, helm pengaman dielektrik, sarung tangan isolasi tegangan tinggi, dan kacamata pelindung.</li>
</ul>

<h2>Pengawasan Petugas K3 Bersertifikat di Setiap Lokasi Proyek</h2>
<p>PT. MSE menempatkan Safety Officer (Petugas K3) bersertifikat Kemnaker RI di setiap proyek lapangan untuk memimpin <em>Toolbox Meeting</em> setiap pagi, memantau kondisi cuaca dan potensi bahaya, serta memastikan seluruh personel mematuhi SOP K3.</p>

<h2>Kepatuhan Regulasi Nasional: PUIL, Standar PLN (SPLN), dan SBU Akmei</h2>
<p>Selain sertifikasi ISO internasional, MSE mematuhi regulasi nasional seperti Persyaratan Umum Instalasi Listrik (PUIL 2020), standar PLN (SPLN), serta memegang Sertifikat Badan Usaha (SBU) Jasa Konstruksi resmi dari LSBU AKMEI / AKLIMA.</p>

<h2>Komitmen Zero Accident untuk Kepuasan dan Kenyamanan Klien Industri</h2>
<p>Bagi PT. Mardika Sarana Engineering, keselamatan kerja, kelestarian lingkungan, dan mutu pekerjaan adalah tiga pilar yang tidak dapat dipisahkan dalam memberikan kepuasan tertinggi (*customer satisfaction*) bagi seluruh mitra industri kami.</p>',
            ],

            [
                'title'        => 'Tantangan dan Rekayasa Pemasangan Kabel Bawah Tanah (SKTT) dan Kabel Laut 20kV di Indonesia',
                'slug'         => 'tantangan-rekayasa-pemasangan-sktt-kabel-laut-20kv-indonesia',
                'excerpt'      => 'Mengupas metode rekayasa penarikan Saluran Kabel Tegangan Tinggi (SKTT) di area padat perkotaan serta teknik instalasi kabel laut 20kV untuk interkoneksi kelistrikan antarpulau di Nusantara.',
                'category'     => 'Konstruksi Kelistrikan',
                'tags'         => ['SKTT', 'Kabel Laut 20kV', 'Transmisi Listrik', 'Kabel Bawah Tanah', 'Infrastruktur Energi'],
                'is_published' => true,
                'published_at' => now()->subDays(20),
                'views'        => 260,
                'author'       => 'Tim Konstruksi Kabel PT. Mardika Sarana Engineering',
                'meta_title'   => 'Instalasi SKTT & Kabel Laut 20kV di Indonesia | PT. MSE',
                'meta_desc'    => 'Metode konstruksi dan pengujian Saluran Kabel Tegangan Tinggi (SKTT) dan instalasi kabel laut 20kV interkoneksi pulau bersama PT. Mardika Sarana Engineering.',
                'meta_keywords'=> 'sktt, kabel bawah tanah, kabel laut 20kv, penarikan kabel transmisi, lancier cable pusher, tesmec tensioner, seba kmt, pt mse',
                'show_toc'     => true,
                'faqs'         => [
                    [
                        'q' => 'Alat apa yang digunakan untuk memastikan penarikan kabel SKTT tidak merusak konduktor?',
                        'a' => 'PT. MSE menggunakan mesin Cable Pusher Lancier 15 ton (EKR-700), Hydraulic Puller Tensioner Tesmec 90 kN, roller kabel putar di setiap tikungan jalur, serta tali baja anti-twist (Ningbo Huatian Anti-Twisting Steel Rope) dengan sistem pemantau gaya tarik otomatis agar tidak melampaui batas elastisitas konduktor.',
                    ],
                    [
                        'q' => 'Pengujian apa yang wajib dilakukan setelah penyambungan kabel SKTT selesai?',
                        'a' => 'Setelah proses terminasi dan jointing selesai, dilakukan pengujian tahanan isolasi (Insulation Resistance), pengukuran tahanan selubung luar (sheath test), pengujian Hi-Pot / VLF (Very Low Frequency) menggunakan Seba KMT High Voltage Test Set, serta pengujian Partial Discharge.',
                    ],
                    [
                        'q' => 'Sejauh mana pengalaman PT. MSE dalam pekerjaan transmisi kabel?',
                        'a' => 'Sejak berdiri tahun 1982, PT. Mardika Sarana Engineering telah sukses menyelesaikan berbagai proyek transmisi tegangan tinggi, SKTT perkotaan, dan penarikan kabel laut 20kV di berbagai provinsi di Indonesia dan kawasan Asia Tenggara.',
                    ],
                ],
                'cta_button'   => [
                    'text' => 'Diskusikan Proyek Transmisi Kabel',
                    'url'  => '/contact',
                    'type' => 'url',
                ],
                'content'      => '<p>Sebagai negara kepulauan terbesar di dunia dengan laju urbanisasi yang pesat, Indonesia menghadapi tantangan rekayasa unik dalam menyalurkan energi listrik: dari pusat-pusat pembangkit melintasi selat antarpulau hingga memasuki kawasan perkotaan yang padat bangunan.</p>

<h2>Kebutuhan Penyaluran Listrik Andal di Wilayah Perkotaan dan Kepulauan</h2>
<p>Di kota-kota metropolitan, pembangunan menara transmisi udara (SUTT) sering kali tidak memungkinkan karena keterbatasan lahan bebas jalur transmisi (Right of Way - ROW). Solusinya adalah transmisi bawah tanah melalui <strong>Saluran Kabel Tegangan Tinggi (SKTT)</strong>. Sementara itu, untuk menghubungkan pulau-pulau di Nusantara, teknologi <strong>Saluran Kabel Laut 20kV</strong> menjadi tulang punggung pemerataan rasio elektrifikasi nasional.</p>

<h2>Teknik Instalasi Saluran Kabel Tegangan Tinggi (SKTT)</h2>
<p>Pemasangan kabel bawah tanah tegangan tinggi (70 kV hingga 150 kV) menuntut presisi rekayasa sipil dan elektrikal tingkat tinggi:</p>
<h3>1. Metode Penggalian, Pengeboran (HDD), dan Pemasangan Pipa Proteksi</h3>
<p>Untuk menembus jalan raya protokol dan perlintasan rel kereta api tanpa mengganggu arus lalu lintas, kami menggunakan teknologi <em>Horizontal Directional Drilling (HDD)</em> untuk memasang pipa selubung proteksi HDPE berdaya tahan tinggi.</p>
<h3>2. Penarikan Kabel Presisi dengan Cable Pusher Machine Lancier</h3>
<p>Kabel SKTT memiliki bobot puluhan kilogram per meter dengan diameter tebal. Penarikan kabel tidak boleh dilakukan secara kasar karena gesekan dan gaya tarik berlebih dapat merusak lapisan isolasi XLPE dan selubung timbal (lead sheath). Kami menggunakan mesin <strong>Cable Pusher Lancier 15 ton (tipe EKR-700)</strong> dan <strong>Hydraulic Puller Tensioner Tesmec 90 kN</strong> yang dilengkapi monitor torsi penarikan otomatis.</p>
<h3>3. Sambungan (Jointing) dan Terminasi Kabel Presisi Tinggi</h3>
<p>Pekerjaan penyambungan (straight joint) dan terminasi kabel tegangan tinggi dikerjakan oleh teknisi bersertifikasi khusus (certified jointer) di dalam tenda kerja bersih (clean room environment) dengan pengatur kelembapan udara untuk mencegah partikel debu dan kelembapan mencemari lapisan isolasi.</p>

<h2>Instalasi Kabel Laut 20kV Antarpulau: Ketahanan Terhadap Arus dan Dasar Laut</h2>
<p>Menghubungkan pulau-pulau terluar dan kawasan wisata bahari memerlukan keahlian pemasangan kabel laut yang mampu bertahan menghadapi tekanan arus laut, benturan karang, dan bahaya jangkar kapal nelayan:</p>
<h3>Perencanaan Rute Batimetri dan Pemilihan Armor Kabel Tahan Korosi</h3>
<p>Survei kedalaman laut (batimetri) dan pemetaan kontur dasar laut dilakukan untuk menentukan rute bebas palung dan karang tajam. Kabel laut yang digunakan dilengkapi pelindung baja ganda (double steel wire armor) dan lapisan anti-korosi air asin.</p>
<h3>Metode Penggelaran dan Penguburan Kabel di Dasar Laut</h3>
<p>Kabel digelarkan dari kapal khusus berkonfigurasi *cable laying vessel* dan dikubur di bawah sedimen dasar laut (trenching / water jetting) pada area dangkal untuk melindunginya dari risiko jangkar kapal.</p>

<h2>Armada Peralatan Khusus Penarikan Kabel (Tesmec & Lancier)</h2>
<p>PT. Mardika Sarana Engineering memiliki deretan peralatan penarikan konduktor dan kabel bawah tanah lengkap milik sendiri:</p>
<ul>
    <li><strong>LANCIER:</strong> Cable Pusher Machine 15 tons, tipe EKR-700.</li>
    <li><strong>TESMEC:</strong> Hydraulic Puller Tensioner 90 kN, Hydraulic Press Compressor & Dies 1.840 kN, serta aksesoris lengkap stringing.</li>
    <li><strong>NINGBO HUATIAN:</strong> Anti-Twisting Steel Rope 60 & 70 kN dan single head conductor.</li>
    <li><strong>ELEPHANT & ENERPACK:</strong> Hydraulic Jack 30 hingga 50 tons untuk handling drum kabel raksasa.</li>
</ul>

<h2>Pengujian Integritas Isolasi Kabel: Uji Hi-Pot (Seba KMT HPG70H) & VLF</h2>
<p>Setelah instalasi dan penyambungan selesai, kami melakukan uji tegangan tinggi (Hi-Pot test) menggunakan <em>Seba KMT High Voltage Test Set tipe HPG70H</em>, uji tahanan selubung (sheath test), dan uji partial discharge untuk memastikan kabel sepenuhnya bebas cacat dielektrik sebelum dialiri arus beban komersial.</p>

<h2>Rekam Jejak Proyek Transmisi Kabel PT. Mardika Sarana Engineering Sejak 1982</h2>
<p>Dengan pengalaman lebih dari 40 tahun melayani PT. PLN (Persero), BUMN, dan industri swasta nasional maupun internasional, PT. MSE terus berkomitmen menghadirkan infrastruktur transmisi kabel yang kokoh, efisien, dan berdaya tahan puluhan tahun.</p>',
            ],
        ];

        foreach ($articles as $data) {
            Article::create($data);
        }
    }
}

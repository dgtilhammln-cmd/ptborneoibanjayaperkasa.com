<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Setting;
use App\Models\Service;
use App\Models\GalleryProject;
use App\Models\Article;
use App\Models\Client;
use App\Models\Testimonial;
use App\Models\WaSetting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Clean broken image settings & old card overrides ────────
        Setting::where('key', 'like', 'value_card_%')->delete();
        Setting::where('key', 'like', 'app_img_%')->delete();
        foreach (['logo', 'logo_white', 'favicon', 'og_image_default', 'hero_featured_image', 'about_featured_image', 'edukasi_center_image', 'hero_bg_image_1', 'hero_bg_image_2', 'hero_bg_image_3', 'hero_model2_slide_1', 'hero_model2_slide_2', 'hero_model2_slide_3', 'hero_model2_slide_4'] as $imgKey) {
            $s = Setting::where('key', $imgKey)->first();
            if ($s && !empty($s->value) && !file_exists(storage_path('app/public/' . ltrim($s->value, '/')))) {
                $s->delete();
            }
        }

        // ── Call Other Seeders ──────────────────────────────────────
        $this->call([
            AdminUserSeeder::class,
            HeroSlideSeeder::class,
            SeoSeeder::class,
            ClientSeeder::class,
            PjeProductSeeder::class,
            PjeArticleSeeder::class,
        ]);

        // ── Admin users are seeded via AdminUserSeeder (called above) ─

        // ── Testimonials (Clean legacy & seed 5 PT BIJP testimonials) ─
        Testimonial::query()->delete();
        $bijpTestimonials = [
            ['name'=>'Mitra Kontrak Industri',  'company'=>'Manufaktur Jawa Timur', 'position'=>'Procurement Manager', 'content'=>'Produksi Seal Spacer dan Long Screw sesuai surat kontrak selalu presisi, rapi, dan tepat jadwal pengiriman.', 'rating'=>5, 'order'=>1, 'is_active'=>true],
            ['name'=>'Distributor Perdagangan', 'company'=>'Surabaya & Sidoarjo',   'position'=>'Supply Partner',      'content'=>'Kualitas Bracket TV, Bracket AC, dan perkakas dari PT Borneo Iban Jaya Perkasa konsisten dengan harga yang sangat kompetitif.', 'rating'=>5, 'order'=>2, 'is_active'=>true],
            ['name'=>'Bengkel & Part Otomotif', 'company'=>'Jawa Timur',            'position'=>'Purchasing Lead',     'content'=>'Pedal rem belakang, pangkon plat nomor, dan kunci busi selalu kokoh dan siap memenuhi kebutuhan stok rutin kami.', 'rating'=>5, 'order'=>3, 'is_active'=>true],
            ['name'=>'Kontraktor Konstruksi',   'company'=>'Sidoarjo',              'position'=>'Project Coordinator', 'content'=>'Jasa potong, plong, tekuk, dan swaging pipa sangat membantu mempercepat fabrikasi part pagar dan komponen proyek kami.', 'rating'=>5, 'order'=>4, 'is_active'=>true],
            ['name'=>'Produsen Audio & Custom', 'company'=>'Indonesia',             'position'=>'Production Owner',    'content'=>'Pengerjaan grill speaker, terminal salon, dan pesanan custom logam selalu responsif dengan hasil akhir yang presisi.', 'rating'=>5, 'order'=>5, 'is_active'=>true],
        ];
        foreach ($bijpTestimonials as $tData) {
            Testimonial::create($tData);
        }

        // ── WA Settings ─────────────────────────────────────────────
        WaSetting::query()->delete();
        WaSetting::updateOrCreate(['nomor_wa' => '081259896884'], [
            'label'          => 'Admin & Pemesanan PT BIJP',
            'nomor_wa'       => '081259896884',
            'template_pesan' => 'Halo PT Borneo Iban Jaya Perkasa, saya ingin konsultasi mengenai [produk]. Mohon informasi dan penawaran lebih lanjut. Terima kasih.',
            'is_active'      => 1,
            'is_primary'     => 1,
            'order'          => 1,
            'updated_at'     => now(),
        ]);

        // ── Site Settings ────────────────────────────────────────────
        $settings = [
            // Company
            ['key'=>'company_name',       'value'=>'PT Borneo Iban Jaya Perkasa',           'type'=>'text','group'=>'general','label'=>'Nama Perusahaan'],
            ['key'=>'company_legal_name', 'value'=>'PT. Borneo Iban Jaya Perkasa',          'type'=>'text','group'=>'general','label'=>'Nama Legal Perusahaan'],
            ['key'=>'logo',               'value'=>'settings/logo-ptbijp.png',              'type'=>'image','group'=>'general','label'=>'Logo Utama'],
            ['key'=>'logo_white',         'value'=>'settings/logo-ptbijp.png',              'type'=>'image','group'=>'general','label'=>'Logo Putih'],
            ['key'=>'footer_logo',        'value'=>'settings/logo-ptbijp.png',              'type'=>'image','group'=>'footer','label'=>'Logo Footer'],
            ['key'=>'favicon',            'value'=>'settings/favicon.png',                  'type'=>'image','group'=>'general','label'=>'Favicon'],
            ['key'=>'founding_year',      'value'=>'2007',                                  'type'=>'text','group'=>'general','label'=>'Tahun Berdiri'],
            ['key'=>'app_name',           'value'=>'PT Borneo Iban Jaya Perkasa',           'type'=>'text','group'=>'seo','label'=>'Nama Aplikasi'],
            ['key'=>'app_url',            'value'=>'https://ptborneoibanjayaperkasa.hvmdigital.id', 'type'=>'text','group'=>'seo','label'=>'URL Domain'],
            ['key'=>'company_phone',      'value'=>'(031) 8559-7449',                       'type'=>'text','group'=>'contact','label'=>'Telepon Utama'],
            // Hero
            ['key'=>'hero_headline',      'value'=>'Presisi Manufaktur Logam, Kualitas Tanpa Kompromi.', 'type'=>'text','group'=>'hero','label'=>'Hero Headline'],
            ['key'=>'hero_subheadline',   'value'=>'PT Borneo Iban Jaya Perkasa adalah perusahaan kontraktor industri, perdagangan, dan jasa fabrikasi logam terpercaya sejak 2007.','type'=>'text','group'=>'hero','label'=>'Hero Sub-headline'],
            ['key'=>'hero_cta_primary',   'value'=>'Jelajahi Katalog',                      'type'=>'text','group'=>'hero','label'=>'CTA Primary Text'],
            ['key'=>'hero_cta_secondary', 'value'=>'Konsultasi & Penawaran',                'type'=>'text','group'=>'hero','label'=>'CTA Secondary Text'],
            // Section 1: KEUNGGULAN
            ['key'=>'value_section_label', 'value'=>'KEUNGGULAN',                           'type'=>'text','group'=>'section','label'=>'Label Keunggulan'],
            ['key'=>'value_section_title', 'value'=>'Mengapa Memilih PT Borneo Iban Jaya Perkasa?', 'type'=>'text','group'=>'section','label'=>'Judul Keunggulan'],
            ['key'=>'value_section_desc',  'value'=>'Berbekal pengalaman sejak 2007 dan legalitas resmi, kami berkomitmen memberikan hasil terbaik dari segi harga, presisi, dan kualitas untuk kemitraan jangka panjang.','type'=>'text','group'=>'section','label'=>'Deskripsi Keunggulan'],
            // Section 2: APLIKASI
            ['key'=>'aplikasi_section_label', 'value'=>'BIDANG USAHA & SEGMEN',             'type'=>'text','group'=>'section','label'=>'Label Aplikasi'],
            ['key'=>'aplikasi_section_title', 'value'=>"Solusi Terpadu untuk\nIndustri, Perdagangan & Fabrikasi", 'type'=>'text','group'=>'section','label'=>'Judul Aplikasi'],
            ['key'=>'aplikasi_section_desc',  'value'=>'Melayani produksi berbasis surat kontrak, suplai produk perdagangan berkelanjutan, pesanan custom, serta jasa potong, plong, tekuk, dan swaging pipa.','type'=>'text','group'=>'section','label'=>'Deskripsi Aplikasi'],
            // Section 3: JANGKAUAN KOTA
            ['key'=>'kota_section_title', 'value'=>'Melayani Kemitraan Industri & Perdagangan Nasional', 'type'=>'text','group'=>'section','label'=>'Judul Jangkauan Kota'],
            ['key'=>'kota_section_desc',  'value'=>'Berbasis di Waru, Sidoarjo, PT Borneo Iban Jaya Perkasa siap memenuhi kebutuhan kontrak industri, distribusi produk perdagangan, dan jasa fabrikasi logam ke seluruh Indonesia.','type'=>'text','group'=>'section','label'=>'Deskripsi Jangkauan Kota'],
            // About
            ['key'=>'about_heading',      'value'=>'Mitra Manufaktur & Fabrikasi Logam Terpercaya Sejak 2007', 'type'=>'text','group'=>'about','label'=>'About Heading'],
            ['key'=>'about_text',         'value'=>'Didirikan oleh P. Mashudi pada tahun 2007 dengan nama awal UD. Borneo Putra dan resmi menjadi PT Borneo Iban Jaya Perkasa pada 2019. Kami bergerak di bidang kontraktor industri, perdagangan, dan jasa fabrikasi logam dengan orientasi pada kualitas, kepercayaan, dan keberhasilan jangka panjang.','type'=>'text','group'=>'about','label'=>'About Text'],
            ['key'=>'visi',               'value'=>'Menjadi perusahaan industri dan jasa yang mampu bersaing serta tumbuh dan berkembang secara sehat, menjadi perusahaan terkemuka dengan mengutamakan pelayanan dan mutu, serta menjadi perusahaan berkualitas dengan reputasi global.','type'=>'text','group'=>'about','label'=>'Visi'],
            ['key'=>'misi',               'value'=>'Memperkuat kolaborasi bersama supplier dan distributor, menyediakan produk dan jasa berkualitas tinggi, mengembangkan SDM kompeten dalam lingkungan kerja kondusif, serta menyeimbangkan pencapaian profit, pengembangan SDM, dan kepedulian lingkungan.','type'=>'text','group'=>'about','label'=>'Misi'],
            // Stats
            ['key'=>'stat_years',         'value'=>'19+',                'type'=>'text','group'=>'stats','label'=>'Tahun Pengalaman'],
            ['key'=>'stat_clients',       'value'=>'2007',               'type'=>'text','group'=>'stats','label'=>'Berdiri Sejak'],
            ['key'=>'stat_products',      'value'=>'20+ Lini',           'type'=>'text','group'=>'stats','label'=>'Varian Produk'],
            ['key'=>'stat_coverage',      'value'=>'Nasional',           'type'=>'text','group'=>'stats','label'=>'Jangkauan Layanan'],
            // Contact
            ['key'=>'phone',              'value'=>'(031) 8559-7449',                                          'type'=>'text','group'=>'contact','label'=>'Telepon'],
            ['key'=>'wa1',                'value'=>'081259896884',                                            'type'=>'text','group'=>'contact','label'=>'WhatsApp Utama'],
            ['key'=>'wa2',                'value'=>'081259896884',                                            'type'=>'text','group'=>'contact','label'=>'WhatsApp 2'],
            ['key'=>'email',              'value'=>'pt.borneoibanjayaperkasa@gmail.com',                       'type'=>'text','group'=>'contact','label'=>'Email'],
            ['key'=>'contact_email',      'value'=>'pt.borneoibanjayaperkasa@gmail.com',                       'type'=>'text','group'=>'contact','label'=>'Contact Email'],
            ['key'=>'company_email',      'value'=>'pt.borneoibanjayaperkasa@gmail.com',                       'type'=>'text','group'=>'contact','label'=>'Company Email'],
            ['key'=>'header_topbar_email','value'=>'pt.borneoibanjayaperkasa@gmail.com',                       'type'=>'text','group'=>'header','label'=>'Topbar Email'],
            ['key'=>'address',            'value'=>'Jl. Ngingas Selatan No.31, Ngingas, Kec. Waru, Kabupaten Sidoarjo, Jawa Timur 61256', 'type'=>'text','group'=>'contact','label'=>'Alamat'],
            ['key'=>'company_address',    'value'=>'Jl. Ngingas Selatan No.31, Waru, Sidoarjo 61256.',                           'type'=>'text','group'=>'contact','label'=>'Company Address'],
            ['key'=>'header_topbar_address','value'=>'Jl. Ngingas Selatan No.31, Waru, Sidoarjo 61256.',                         'type'=>'text','group'=>'header','label'=>'Topbar Address'],
            // Footer
            ['key'=>'footer_desc',        'value'=>'Perusahaan kontraktor industri, perdagangan, dan jasa fabrikasi logam terpercaya asal Sidoarjo sejak 2007.','type'=>'text','group'=>'footer','label'=>'Footer Description'],
            ['key'=>'copyright',          'value'=>'© 2007-2026 PT Borneo Iban Jaya Perkasa. All rights reserved.','type'=>'text','group'=>'footer','label'=>'Copyright'],
            // Page Heroes (About, Product, Article, Contact)
            ['key'=>'page_about_hero_label',   'value'=>'TENTANG KAMI', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Label'],
            ['key'=>'page_about_hero_title',   'value'=>'Profil PT Borneo Iban Jaya Perkasa', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Title'],
            ['key'=>'page_about_hero_desc',    'value'=>'Berdiri sejak 2007 dari UD. Borneo Putra dan resmi menjadi PT pada 2019. Mitra manufaktur komponen logam, perdagangan, dan jasa fabrikasi di seluruh Indonesia.', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Description'],

            ['key'=>'page_product_hero_label', 'value'=>'KATALOG PRODUK', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Label'],
            ['key'=>'page_product_hero_title', 'value'=>'Produk Komponen Logam & Perkakas', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Title'],
            ['key'=>'page_product_hero_desc',  'value'=>'Seal Spacer, Long Screw, Bracket TV/AC, Engsel Pintu Besi, alat teknik & perkakas, hingga part otomotif & sound system. Melayani grosir, satuan & kontrak ke seluruh Indonesia.', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Description'],

            ['key'=>'page_article_hero_label', 'value'=>'ARTIKEL & INSIGHT', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Label'],
            ['key'=>'page_article_hero_title', 'value'=>'Wawasan & Panduan Fabrikasi Logam', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Title'],
            ['key'=>'page_article_hero_desc',  'value'=>'Pelajari panduan pengadaan komponen logam, kontrak industri, serta layanan jasa potong, plong, tekuk, dan swaging pipa bersama PT Borneo Iban Jaya Perkasa.', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Description'],

            // Article Side Card & Bottom CTA settings
            ['key'=>'page_articles_side_card_label', 'value'=>'KONSULTASI GRATIS', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Label'],
            ['key'=>'page_articles_side_card_title', 'value'=>'Butuh Komponen atau Fabrikasi Logam?', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Title'],
            ['key'=>'page_articles_side_card_desc',  'value'=>'Tim PT Borneo Iban Jaya Perkasa siap membantu konsultasi pesanan grosir, satuan, kontrak industri, hingga jasa potong, plong, tekuk, dan swaging pipa.', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Description'],
            ['key'=>'page_articles_side_card_btn_text', 'value'=>'Konsultasi Gratis', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Button Text'],
            ['key'=>'page_articles_side_card_btn_url',  'value'=>'/contact', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Button URL'],
            ['key'=>'page_articles_side_card_bg_start','value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Start Color'],
            ['key'=>'page_articles_side_card_bg_end',  'value'=>'#1E293B', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card End Color'],
            ['key'=>'page_articles_side_card_bg_dir',  'value'=>'135deg', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Angle'],
            ['key'=>'page_articles_side_card_text_color','value'=>'#FFFFFF', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Text Color'],

            ['key'=>'page_articles_cta_label',  'value'=>'KONSULTASI GRATIS', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Label'],
            ['key'=>'page_articles_cta_title',  'value'=>'Mitra Manufaktur & Fabrikasi Logam Terpercaya', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Title'],
            ['key'=>'page_articles_cta_desc',   'value'=>'Hubungi tim PT Borneo Iban Jaya Perkasa untuk konsultasi pesanan grosir, satuan, kontrak industri, maupun jasa potong, plong, tekuk, dan swaging pipa.', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Description'],
            ['key'=>'page_articles_cta_bg_start','value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Start Color'],
            ['key'=>'page_articles_cta_bg_end',  'value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA End Color'],
            ['key'=>'page_articles_cta_text_color','value'=>'#FFFFFF', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Text Color'],

            ['key'=>'page_contact_hero_label', 'value'=>'KONTAK KAMI', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Label'],
            ['key'=>'page_contact_hero_title', 'value'=>'Hubungi PT Borneo Iban Jaya Perkasa', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Title'],
            ['key'=>'page_contact_hero_desc',  'value'=>'Kunjungi workshop kami di Jl. Ngingas Selatan No.31, Waru, Sidoarjo atau hubungi tim kami via WhatsApp 0812-5989-6884 untuk konsultasi dan penawaran harga.', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Description'],
            // SEO
            ['key'=>'meta_title_home',   'value'=>'PT Borneo Iban Jaya Perkasa | Manufaktur Logam, Kontraktor Industri & Fabrikasi',  'type'=>'text','group'=>'seo','label'=>'Meta Title Home'],
            ['key'=>'meta_desc_home',    'value'=>'PT Borneo Iban Jaya Perkasa adalah perusahaan kontraktor industri, perdagangan, dan jasa fabrikasi logam (potong, plong, tekuk, swaging pipa) terpercaya sejak 2007 di Sidoarjo.','type'=>'text','group'=>'seo','label'=>'Meta Desc Home'],
            // Home Hero & About & Section Overrides
            ['key'=>'page_home_hero_title',       'value'=>"Presisi Manufaktur Logam,\nKualitas Tanpa Kompromi.", 'type'=>'text','group'=>'page_hero'],
            ['key'=>'page_home_hero_desc',        'value'=>'PT Borneo Iban Jaya Perkasa adalah perusahaan kontraktor industri, perdagangan, dan jasa fabrikasi logam terpercaya sejak 2007.', 'type'=>'text','group'=>'page_hero'],
            ['key'=>'hero_model2_line1',          'value'=>'Presisi Manufaktur Logam,', 'type'=>'text','group'=>'hero'],
            ['key'=>'hero_model2_prefix',         'value'=>'Kualitas', 'type'=>'text','group'=>'hero'],
            ['key'=>'hero_model2_highlight',      'value'=>'Tanpa Kompromi', 'type'=>'text','group'=>'hero'],
            ['key'=>'about_badge_text',           'value'=>'Who We Are', 'type'=>'text','group'=>'about'],
            ['key'=>'about_heading_line1',        'value'=>'Mitra Manufaktur &', 'type'=>'text','group'=>'about'],
            ['key'=>'about_heading_line2',        'value'=>'Fabrikasi Terpercaya', 'type'=>'text','group'=>'about'],
            ['key'=>'about_desc',                 'value'=>'Berawal dari UD. Borneo Putra pada tahun 2007 dan resmi menjadi PT Borneo Iban Jaya Perkasa pada 2019 - menghadirkan manufaktur komponen logam presisi, perdagangan, dan jasa fabrikasi berstandar profesional.', 'type'=>'textarea','group'=>'about'],
            ['key'=>'about_client_tagline',       'value'=>'Dipercaya mitra industri, perdagangan, konstruksi, dan otomotif di Indonesia', 'type'=>'text','group'=>'about'],
            ['key'=>'about_floating_badge_text',  'value'=>'Manufaktur & Fabrikasi Sejak 2007', 'type'=>'text','group'=>'about'],
            ['key'=>'about_stat1_val',            'value'=>'19+', 'type'=>'text','group'=>'stats'],
            ['key'=>'about_stat1_label',          'value'=>'Tahun Pengalaman', 'type'=>'text','group'=>'stats'],
            ['key'=>'about_stat2_val',            'value'=>'20+', 'type'=>'text','group'=>'stats'],
            ['key'=>'about_stat2_label',          'value'=>'Lini Produk Logam', 'type'=>'text','group'=>'stats'],
            ['key'=>'about_stat3_val',            'value'=>'4-in-1', 'type'=>'text','group'=>'stats'],
            ['key'=>'about_stat3_label',          'value'=>'Jasa Fabrikasi Logam', 'type'=>'text','group'=>'stats'],
            ['key'=>'product_section_title',      'value'=>"Produk & Komponen\nLogam Berkualitas", 'type'=>'text','group'=>'section'],
            ['key'=>'product_section_desc',       'value'=>'Dari kebutuhan kontrak industri (Seal Spacer, Long Screw), otomotif & motor, perkakas tukang, hingga part pagar, bracket, dan sound system - diproduksi presisi dengan standar mutu terjaga.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'kota_stat_1_title',          'value'=>'Berdiri Sejak 2007', 'type'=>'text','group'=>'section'],
            ['key'=>'kota_stat_1_sub',            'value'=>'Berawal dari UD. Borneo Putra dan resmi berbadan hukum PT pada 2019 dengan rekam jejak industri yang solid.', 'type'=>'text','group'=>'section'],
            ['key'=>'kota_stat_2_title',          'value'=>'Legalitas Resmi Lengkap', 'type'=>'text','group'=>'section'],
            ['key'=>'kota_stat_2_sub',            'value'=>'Terdaftar resmi dengan Akta Notaris, SK Kemenkumham AHU-0045445, NIB 9120206942602, dan NPWP perusahaan.', 'type'=>'text','group'=>'section'],
            ['key'=>'kota_stat_3_title',          'value'=>'Kontrak, Custom & Fabrikasi', 'type'=>'text','group'=>'section'],
            ['key'=>'kota_stat_3_sub',            'value'=>'Melayani produksi kontrak industri, pesanan custom, serta jasa potong, plong, tekuk, dan swaging pipa.', 'type'=>'text','group'=>'section'],
            // Edukasi / Layanan Terpadu Section
            ['key'=>'edukasi_badge',              'value'=>'Layanan Terpadu PJE', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_title',              'value'=>'Solusi Lengkap Bengkel Modern & Layanan Purna Jual', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_desc',               'value'=>'Mulai dari konsultasi pemilihan produk, pengadaan, instalasi, pelatihan mekanik, perawatan berkala, hingga ketersediaan suku cadang asli.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_center_badge',       'value'=>'HESHBON · CEMB · LAWRENCE', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_center_quote',       'value'=>'Investasi peralatan bengkel yang tepat meningkatkan efisiensi servis, akurasi pengerjaan, dan kepercayaan pelanggan bengkel Anda.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_center_name',        'value'=>'Tim Teknis PJE', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_center_role',        'value'=>'Instalasi & Training Spesialis', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c1_quote',           'value'=>'Pemilihan two post lift, four post lift, dan scissor lift yang sesuai kapasitas menjamin keamanan kerja mekanik dan daya tahan jangka panjang.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_c1_name',            'value'=>'Lift Equipment', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c1_role',            'value'=>'Automotive Lifting', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c2_quote',           'value'=>'Kombinasi tyre changer, wheel balancer, dan spooring 3D mempercepat servis ban sekaligus menghasilkan presisi penyetelan roda yang optimal.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_c2_name',            'value'=>'Tire & Spooring', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c2_role',            'value'=>'Wheel Service Division', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c3_quote',           'value'=>'Didukung tenaga teknis andal untuk instalasi, pelatihan pengoperasian alat, perawatan berkala, dan ketersediaan suku cadang resmi.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_c3_name',            'value'=>'After Sales PJE', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c3_role',            'value'=>'Maintenance & Sparepart', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c4_quote',           'value'=>'Peralatan diagnostik seperti engine scanner, uji emisi, dan ATF changer membantu bengkel menangani kendaraan modern secara akurat.', 'type'=>'textarea','group'=>'section'],
            ['key'=>'edukasi_c4_name',            'value'=>'Diagnostic & Tune-Up', 'type'=>'text','group'=>'section'],
            ['key'=>'edukasi_c4_role',            'value'=>'Workshop Equipment', 'type'=>'text','group'=>'section'],
            // Footer Overrides
            ['key'=>'footer_contact_address',     'value'=>'Jl. Ngingas Selatan No.31, Ngingas, Kec. Waru, Kabupaten Sidoarjo, Jawa Timur 61256', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_contact_hours',       'value'=>"Senin - Jumat: 08:00 - 17:00 WIB\nSabtu: 08:00 - 15:00 WIB", 'type'=>'textarea','group'=>'footer'],
            ['key'=>'footer_brand_bio',           'value'=>'Perusahaan kontraktor industri, perdagangan, dan jasa fabrikasi logam terpercaya asal Sidoarjo sejak 2007.', 'type'=>'textarea','group'=>'footer'],
            ['key'=>'footer_col_1_title',         'value'=>'Tautan Penting', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_col_1_links',         'value'=>"Beranda | /\nKatalog Produk | /product\nJasa Fabrikasi | /service\nArtikel & Insight | /articles\nHubungi Kami | /contact", 'type'=>'textarea','group'=>'footer'],
            ['key'=>'footer_col_2_title',         'value'=>'Jasa Fabrikasi', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_col_2_links',         'value'=>"Jasa Potong Logam | /service\nJasa Plong Punching | /service\nJasa Tekuk Bending | /service\nJasa Swaging Pipa | /service", 'type'=>'textarea','group'=>'footer'],
            ['key'=>'footer_cta_bg',              'value'=>'#0084ff', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_bottom_bg',           'value'=>'#0084ff', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_bg_color',            'value'=>'#FFFFFF', 'type'=>'text','group'=>'footer'],
            ['key'=>'footer_copyright',           'value'=>'© 2007-2026 PT Borneo Iban Jaya Perkasa. All rights reserved.', 'type'=>'text','group'=>'footer'],
            ['key'=>'maps_embed',                 'value'=>'https://www.google.com/maps?q=Jl.+Ngingas+Selatan+No.31,+Ngingas,+Kec.+Waru,+Kabupaten+Sidoarjo,+Jawa+Timur+61256&hl=id&z=17&output=embed', 'type'=>'text','group'=>'footer'],
        ];
        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], array_merge($s, ['created_at'=>now(),'updated_at'=>now()]));
        }

        // Replace any remaining red hex colors in settings DB with #0084ff
        foreach (Setting::all() as $row) {
            if (!empty($row->value) && preg_match('/#(dc2626|ef4444|b91c1c|991b1b|f87171)/i', $row->value)) {
                $row->value = preg_replace('/#(dc2626|ef4444|b91c1c|991b1b|f87171)/i', '#0084ff', $row->value);
                $row->save();
            }
        }

        // ── Gallery Projects & Equipments (Cleared) ──────────────────
        GalleryProject::query()->delete();
        if (\Illuminate\Support\Facades\Schema::hasTable('equipments')) {
            \Illuminate\Support\Facades\DB::table('equipments')->delete();
        }

        // ── Clients ──────────────────────────────────────────────────
        $this->call(ClientSeeder::class);

        // ── MCP Server Settings & Tokens ─────────────────────────────
        $this->call(McpSeeder::class);

        // ── Testimonials (5 Testimoni PT Borneo Iban Jaya Perkasa) ───
        Testimonial::query()->delete();
        Testimonial::insert([
            [
                'name'=>'Mitra Kontrak Industri',
                'company'=>'Manufaktur Jawa Timur',
                'position'=>'Procurement Manager',
                'content'=>'Produksi Seal Spacer dan Long Screw sesuai surat kontrak selalu presisi, rapi, dan tepat jadwal pengiriman.',
                'rating'=>5,'is_active'=>1,'order'=>1,'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'name'=>'Distributor Perdagangan',
                'company'=>'Surabaya & Sidoarjo',
                'position'=>'Supply Partner',
                'content'=>'Kualitas Bracket TV, Bracket AC, dan perkakas dari PT Borneo Iban Jaya Perkasa konsisten dengan harga yang sangat kompetitif.',
                'rating'=>5,'is_active'=>1,'order'=>2,'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'name'=>'Bengkel & Part Otomotif',
                'company'=>'Jawa Timur',
                'position'=>'Purchasing Lead',
                'content'=>'Pedal rem belakang, pangkon plat nomor, dan kunci busi selalu kokoh dan siap memenuhi kebutuhan stok rutin kami.',
                'rating'=>5,'is_active'=>1,'order'=>3,'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'name'=>'Kontraktor Konstruksi',
                'company'=>'Sidoarjo',
                'position'=>'Project Coordinator',
                'content'=>'Jasa potong, plong, tekuk, dan swaging pipa sangat membantu mempercepat fabrikasi part pagar dan komponen proyek kami.',
                'rating'=>5,'is_active'=>1,'order'=>4,'created_at'=>now(),'updated_at'=>now()
            ],
            [
                'name'=>'Produsen Audio & Custom',
                'company'=>'Indonesia',
                'position'=>'Production Owner',
                'content'=>'Pengerjaan grill speaker, terminal salon, dan pesanan custom logam selalu responsif dengan hasil akhir yang presisi.',
                'rating'=>5,'is_active'=>1,'order'=>5,'created_at'=>now(),'updated_at'=>now()
            ],
        ]);
    }
}


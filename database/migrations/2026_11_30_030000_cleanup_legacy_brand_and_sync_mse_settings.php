<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use App\Models\HeroSlide;
use App\Models\Client;
use App\Models\Testimonial;
use App\Models\WaSetting;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Update Core Settings to genuine PT. Mardika Sarana Engineering (MSE) ──
        $mseSettings = [
            'company_name'                  => 'PT. Mardika Sarana Engineering',
            'company_legal_name'            => 'PT. Mardika Sarana Engineering',
            'app_name'                      => 'PT. Mardika Sarana Engineering',
            'app_url'                       => 'https://jasamaintenancetrafo.hvmdigital.id',
            'company_phone'                 => '0818-0589-0181',
            'phone'                         => '0818-0589-0181',
            'wa1'                           => '081805890181',
            'email'                         => 'office@mse.co.id',
            'contact_email'                 => 'office@mse.co.id',
            'address'                       => 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur, Indonesia',
            'address_street'                => 'Jl. Tenggilis Lama IV No. 54',
            'address_city'                  => 'Surabaya',
            'address_province'              => 'Jawa Timur',
            'address_postal'                => '60299',
            'footer_desc'                   => 'Penyedia jasa konstruksi kelistrikan terintegrasi, filtrasi & uji minyak trafo online, serta testing & commissioning gardu induk berpengalaman sejak 1982.',
            'copyright'                     => '© 1982-2026 PT. Mardika Sarana Engineering. All rights reserved.',

            // Hero section
            'hero_headline'                 => 'Solusi Konstruksi & Maintenance Transformator Terpercaya',
            'hero_subheadline'              => 'PT. Mardika Sarana Engineering menyediakan layanan filtrasi minyak trafo online tanpa downtime, testing & commissioning gardu induk, dan perawatan kelistrikan terintegrasi sejak 1982.',
            'hero_cta_primary'              => 'Hubungi WhatsApp',
            'hero_cta_secondary'            => 'Lihat Layanan Kami',

            // Keunggulan (Value)
            'value_section_label'           => 'KEUNGGULAN',
            'value_section_title'           => 'Mengapa Pilih PT. Mardika Sarana Engineering?',
            'value_section_desc'            => 'Layanan konstruksi kelistrikan dan pemeliharaan transformator berkualitas tinggi untuk industri besar, utilitas, dan infrastruktur di seluruh Indonesia.',

            // Aplikasi
            'aplikasi_section_label'        => 'APLIKASI',
            'aplikasi_section_title'        => "Cocok untuk\nBerbagai Industri",
            'aplikasi_section_desc'         => 'PT. Mardika Sarana Engineering menyediakan layanan konstruksi kelistrikan, pemeliharaan transformator, filtrasi minyak trafo, dan testing commissioning yang dirancang untuk berbagai sektor industri dan utilitas.',

            // Jangkauan Kota
            'kota_section_title'            => 'Melayani Proyek di Seluruh Indonesia',
            'kota_section_desc'             => 'PT. Mardika Sarana Engineering siap memobilisasi tim engineer, peralatan uji berstandar internasional, dan unit oil purifier ke lokasi gardu induk dan fasilitas industri Anda di seluruh Nusantara.',

            // About
            'about_heading'                 => 'Solusi Kelistrikan & Maintenance Transformator Terintegrasi',
            'about_text'                    => 'PT. Mardika Sarana Engineering (MSE) adalah perusahaan kontraktor kelistrikan dan spesialis pemeliharaan transformator yang berdiri sejak tahun 1982. Kami berkomitmen memberikan solusi teknis terbaik dengan standar mutu dan keselamatan kerja tertinggi.',
            'visi'                          => 'Menjadi perusahaan penyedia jasa konstruksi kelistrikan dan maintenance transformator terkemuka di Indonesia yang mengutamakan mutu, keandalan, dan keselamatan kerja.',
            'misi'                          => 'Memberikan layanan engineering, filtrasi minyak trafo, pengujian, dan komisioning gardu induk dengan keahlian teknis tinggi, integritas profesional, dan kepuasan pelanggan maksimal.',
            'stat_years'                    => '40+',
            'stat_clients'                  => '300+',
            'stat_products'                 => '500+ Trafo',
            'stat_coverage'                 => 'Seluruh Indonesia',

            // Page Heroes (Titles made simple & clean as requested)
            'page_about_hero_label'         => 'TENTANG KAMI',
            'page_about_hero_title'         => 'Tentang Kami',
            'page_about_hero_desc'          => 'Berpengalaman lebih dari 40 tahun dalam konstruksi kelistrikan, pengujian gardu induk, dan pemeliharaan transformator di seluruh Indonesia.',

            'page_product_hero_label'       => 'LAYANAN & PRODUK',
            'page_product_hero_title'       => 'Layanan & Produk',
            'page_product_hero_desc'        => 'Solusi pemeliharaan transformator komprehensif, filtrasi minyak trafo online, overhaul, dan pengadaan perlengkapan trafo berstandar internasional.',
            'product_section_desc'          => 'Solusi komprehensif pemeliharaan transformator, filtrasi minyak trafo, dan pengadaan perlengkapan trafo industri.',

            'page_article_hero_label'       => 'INFORMASI & TEKNIS',
            'page_article_hero_title'       => 'Artikel',
            'page_article_hero_desc'        => 'Pelajari panduan teknis purifikasi oli trafo, prosedur testing & commissioning gardu induk, standar pengujian laboratorium, dan K3 kelistrikan dari PT. Mardika Sarana Engineering.',

            'page_contact_hero_label'       => 'HUBUNGI KAMI',
            'page_contact_hero_title'       => 'Hubungi Kami',
            'page_contact_hero_desc'        => 'Tim PT. Mardika Sarana Engineering siap membantu kebutuhan proyek dan pemeliharaan transformator Anda. Hubungi kami untuk konsultasi teknis, penawaran harga, dan kunjungan lapangan.',

            // Article Sidebar & Bottom CTA
            'page_articles_side_card_label' => 'KONSULTASI TEKNIS',
            'page_articles_side_card_title' => 'Butuh Layanan Maintenance Trafo?',
            'page_articles_side_card_desc'  => 'Tim engineer PT. Mardika Sarana Engineering siap membantu perawatan, filtrasi oli trafo online tanpa downtime, dan pengujian gardu induk di lokasi Anda.',

            'page_articles_cta_label'       => 'KONSULTASI GRATIS',
            'page_articles_cta_title'       => 'Optimalkan Keandalan Trafo & Gardu Induk Fasilitas Anda',
            'page_articles_cta_desc'        => 'Hubungi teknisi spesialis PT. Mardika Sarana Engineering untuk survei lapangan, pengujian minyak trafo, atau estimasi biaya perawatan komprehensif.',

            // SEO & Schema
            'seo_slogan'                    => 'Solusi Kelistrikan & Maintenance Transformator Terpercaya',
            'seo_founding_date'             => '1982',
            'seo_founder_name'              => 'PT. Mardika Sarana Engineering',
            'seo_knows_about'               => 'Maintenance Trafo, Filtrasi Minyak Trafo Online, Purifikasi Oli Trafo, Gardu Induk GIS AIS, Testing Commissioning, Overhaul Trafo, Konstruksi Kelistrikan',
            'meta_title_home'               => 'PT. Mardika Sarana Engineering | Jasa Konstruksi Kelistrikan & Maintenance Trafo',
            'meta_desc_home'                => 'PT. MSE - layanan konstruksi gardu induk, filtrasi minyak trafo online, dan testing commissioning bersertifikat ISO sejak 1982. Hubungi: office@mse.co.id',
        ];

        foreach ($mseSettings as $key => $val) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value'      => $val,
                    'type'       => 'text',
                    'group'      => 'general',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // ── 2. Ensure breadcrumb image synchronization ──
        $uploadedBreadcrumb = DB::table('settings')->where('key', 'page_hero_global_bg_image')->value('value');
        if (empty($uploadedBreadcrumb)) {
            $uploadedBreadcrumb = DB::table('settings')->where('key', 'breadcrumb_bg')->value('value');
            if (!empty($uploadedBreadcrumb)) {
                DB::table('settings')->updateOrInsert(
                    ['key' => 'page_hero_global_bg_image'],
                    ['value' => $uploadedBreadcrumb, 'type' => 'image', 'group' => 'page_management', 'updated_at' => now()]
                );
            }
        } elseif (!empty($uploadedBreadcrumb)) {
            DB::table('settings')->updateOrInsert(
                ['key' => 'breadcrumb_bg'],
                ['value' => $uploadedBreadcrumb, 'type' => 'image', 'group' => 'page_management', 'updated_at' => now()]
            );
        }

        // Clean empty string overrides so pages always inherit the global background image
        DB::table('settings')->whereIn('key', [
            'page_hero_equipment_bg_image',
            'page_hero_artikel_bg_image',
            'page_hero_services_bg_image',
            'page_hero_about_bg_image',
            'page_hero_contact_bg_image',
            'page_hero_gallery_bg_image',
        ])->where(function($q) {
            $q->whereNull('value')->orWhere('value', '');
        })->delete();

        // ── 3. Update WA Template Message ──
        DB::table('wa_settings')->update([
            'template_pesan' => 'Halo PT. Mardika Sarana Engineering, saya ingin konsultasi layanan [produk]. Mohon informasi lebih lanjut. Terima kasih.'
        ]);

        // ── 4. Replace Legacy Hotel/Catering Clients with Industrial Clients ──
        $industrialClients = [
            ['name' => 'PT. PLN (Persero)',                'city' => 'Indonesia', 'order' => 1],
            ['name' => 'PT. Krakatau Steel (Persero) Tbk', 'city' => 'Cilegon',   'order' => 2],
            ['name' => 'PT. Pertamina (Persero)',          'city' => 'Indonesia', 'order' => 3],
            ['name' => 'PT. Pelabuhan Indonesia (Pelindo)', 'city' => 'Surabaya',  'order' => 4],
        ];

        // Delete any legacy clients containing "Natour", "Aerofood", "Sari Reksa", "Boga"
        DB::table('clients')->where('name', 'like', '%Natour%')
            ->orWhere('name', 'like', '%Aerofood%')
            ->orWhere('name', 'like', '%Sari Reksa%')
            ->orWhere('name', 'like', '%Boga%')
            ->delete();

        foreach ($industrialClients as $cl) {
            DB::table('clients')->updateOrInsert(
                ['name' => $cl['name']],
                [
                    'city'       => $cl['city'],
                    'order'      => $cl['order'],
                    'is_active'  => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // ── 5. Replace Legacy Catering Testimonials with Engineering Testimonials ──
        DB::table('testimonials')->where('company', 'like', '%Grand Surabaya%')
            ->orWhere('company', 'like', '%Nusantara Bistro%')
            ->orWhere('company', 'like', '%Berkah Catering%')
            ->delete();

        $mseTestimonials = [
            [
                'name'       => 'Ir. Bambang Trihatmojo',
                'company'    => 'PT. Krakatau Steel Tbk',
                'position'   => 'Maintenance Manager',
                'content'    => 'PT. Borneotelah menjadi mitra andalan kami dalam purifikasi oli trafo secara online. Pekerjaan terlaksana tepat waktu tanpa ada downtime pada lini produksi baja kami.',
                'rating'     => 5,
                'is_active'  => 1,
                'order'      => 1,
            ],
            [
                'name'       => 'Dwi Kurniawan, ST',
                'company'    => 'PT. PLN (Persero) Transmisi',
                'position'   => 'Supervisor Gardu Induk',
                'content'    => 'Kualitas pengerjaan testing & commissioning relai proteksi dan bay trafo oleh tim MSE sangat teliti dan memenuhi seluruh SOP keselamatan kelistrikan tegangan tinggi.',
                'rating'     => 5,
                'is_active'  => 1,
                'order'      => 2,
            ],
            [
                'name'       => 'Hendra Sasmita',
                'company'    => 'PT. Pelabuhan Indonesia',
                'position'   => 'Kabag Fasilitas Listrik',
                'content'    => 'Respon cepat dan komitmen tinggi. Ketika terjadi indikasi anomali pada transformator gardu kami, tim MSE langsung siap memobilisasi peralatan uji dan memberikan laporan DGA yang akurat.',
                'rating'     => 5,
                'is_active'  => 1,
                'order'      => 3,
            ],
        ];

        foreach ($mseTestimonials as $t) {
            DB::table('testimonials')->updateOrInsert(
                ['name' => $t['name']],
                array_merge($t, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        // ── 6. Update Hero Slides (replace any ceramic slides with MSE engineering slides) ──
        $oldSlideExists = DB::table('hero_slides')->where('title', 'like', '%Tableware%')
            ->orWhere('title', 'like', '%Keramik%')
            ->orWhere('subtitle', 'like', '%Sukses Makmur%')
            ->orWhere('tags', 'like', '%Piring Keramik%')
            ->exists();

        if ($oldSlideExists || DB::table('hero_slides')->count() === 0) {
            DB::table('hero_slides')->delete();
            DB::table('hero_slides')->insert([
                [
                    'title'        => "Solusi Konstruksi & Maintenance\nTransformator Terpercaya",
                    'subtitle'     => 'PT. Mardika Sarana Engineering',
                    'description'  => 'Layanan konstruksi gardu induk, filtrasi minyak trafo online tanpa downtime, serta testing & commissioning berpengalaman sejak 1982.',
                    'tags'         => 'Maintenance Trafo, Filtrasi Minyak, Gardu Induk, Testing Commissioning, ISO Certified',
                    'stat_1_value' => '40+',
                    'stat_1_label' => 'Tahun Pengalaman',
                    'stat_2_value' => '300+',
                    'stat_2_label' => 'Klien Industri',
                    'stat_3_value' => '500+',
                    'stat_3_label' => 'Unit Trafo Ditangani',
                    'order'        => 1,
                    'is_active'    => 1,
                    'image'        => null,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ],
                [
                    'title'        => "Filtrasi Minyak Trafo Online\nTanpa Pemadaman Listrik",
                    'subtitle'     => 'High Vacuum Oil Purifier',
                    'description'  => 'Meningkatkan breakdown voltage dan keandalan dielektrik minyak trafo menggunakan unit degasifikasi vakum modern tanpa mengganggu operasional.',
                    'tags'         => 'Purifikasi Minyak, Breakdown Voltage, Uji DGA, Treatment Oli, Live Trafo',
                    'stat_1_value' => '100%',
                    'stat_1_label' => 'Online Treatment',
                    'stat_2_value' => '80 kV',
                    'stat_2_label' => 'Tegangan Tembus',
                    'stat_3_value' => '24/7',
                    'stat_3_label' => 'Siap Mobilisasi',
                    'order'        => 2,
                    'is_active'    => 1,
                    'image'        => null,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ],
                [
                    'title'        => "Testing & Commissioning Gardu Induk\nStandar PLN & IEC",
                    'subtitle'     => 'Spesialis Tegangan Tinggi TM/TT',
                    'description'  => 'Pengujian relai proteksi, gas SF6, tahanan isolasi, dan komisioning gardu induk GIS/AIS untuk utilitas dan industri berat di seluruh Indonesia.',
                    'tags'         => 'Gardu Induk GIS AIS, Relai Proteksi, Uji SF6, Tegangan Tinggi, Standar IEC',
                    'stat_1_value' => '1982',
                    'stat_1_label' => 'Tahun Berdiri',
                    'stat_2_value' => 'ISO',
                    'stat_2_label' => 'Sertifikasi K3 & Mutu',
                    'stat_3_value' => 'Nasional',
                    'stat_3_label' => 'Jangkauan Proyek',
                    'order'        => 3,
                    'is_active'    => 1,
                    'image'        => null,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ],
            ]);
        }
    }

    public function down(): void
    {
        // No down needed
    }
};

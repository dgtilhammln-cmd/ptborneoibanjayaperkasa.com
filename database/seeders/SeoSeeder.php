<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

/**
 * SEO, AEO & GEO Schema Seeder for PT Borneo Iban Jaya Perkasa.
 */
class SeoSeeder extends Seeder
{
    public function run(): void
    {
        $companyName = 'PT Borneo Iban Jaya Perkasa';
        Setting::set('company_name', $companyName, 'text', 'general');
        Setting::set('company_legal_name', 'PT Borneo Iban Jaya Perkasa', 'text', 'seo');
        Setting::set('company_tagline', 'Produsen & Distributor Komponen Logam, Perkakas & Jasa Fabrikasi Presisi Sejak 2007', 'text', 'general');
        Setting::set('founding_year', '2007', 'text', 'general');

        // 1. Meta Titles, Descriptions, and Keywords per Page
        $seo = [
            'home' => [
                'title'    => $companyName . ' | Produsen Komponen Logam & Jasa Fabrikasi Indonesia',
                'desc'     => 'Produsen & distributor komponen logam, alat teknik, part otomotif, serta jasa potong, plong, tekuk, dan swaging pipa sejak 2007 di Waru, Sidoarjo. Melayani grosir, satuan & kontrak ke seluruh Indonesia.',
                'keywords' => 'pt borneo iban jaya perkasa, produsen komponen logam sidoarjo, jasa potong plat logam, jasa plong punching, jasa tekuk bending, jasa swaging pipa, seal spacer, long screw, bracket tv, grosir alat teknik',
            ],
            'about' => [
                'title'    => 'Tentang ' . $companyName . ' | Manufaktur & Fabrikasi Logam Sejak 2007',
                'desc'     => 'Profil PT Borneo Iban Jaya Perkasa (berdiri sejak 2007 dari UD. Borneo Putra, resmi PT pada 2019). Mitra kontraktor industri, perdagangan grosir/satuan, dan fabrikasi logam resmi di Sidoarjo.',
                'keywords' => 'tentang pt borneo iban jaya perkasa, ud borneo putra, pabrik komponen logam sidoarjo, kontraktor industri waru sidoarjo',
            ],
            'services' => [
                'title'    => 'Katalog Produk & Jasa Fabrikasi Logam | ' . $companyName,
                'desc'     => 'Katalog lengkap produk manufaktur logam (Seal Spacer, Long Screw, Bracket TV/AC, Engsel, Perkakas, Part Otomotif & Sound System) serta jasa potong, plong, tekuk & swaging pipa seluruh Indonesia.',
                'keywords' => 'katalog komponen logam, jual seal spacer, jual long screw, jasa potong logam surabaya sidoarjo, jasa tekuk plat, grosir komponen logam',
            ],
            'gallery' => [
                'title'    => 'Galeri Produksi & Fabrikasi | ' . $companyName,
                'desc'     => 'Dokumentasi hasil produksi komponen logam, pesanan custom, serta pengerjaan jasa potong, plong, tekuk, dan swaging pipa oleh PT Borneo Iban Jaya Perkasa.',
                'keywords' => 'galeri fabrikasi logam, dokumentasi produksi komponen logam, hasil swaging pipa',
            ],
            'articles' => [
                'title'    => 'Artikel & Insight Manufaktur Logam | ' . $companyName,
                'desc'     => 'Artikel dan panduan seputar fabrikasi logam presisi, pengadaan kontrak industri, pemilihan komponen besi & perkakas, serta solusi custom dari PT Borneo Iban Jaya Perkasa.',
                'keywords' => 'artikel fabrikasi logam, panduan kontrak industri, tips komponen logam, jasa swaging tekuk potong plat',
            ],
            'contact' => [
                'title'    => 'Hubungi Kami - Konsultasi & Penawaran | ' . $companyName,
                'desc'     => 'Hubungi PT Borneo Iban Jaya Perkasa di Jl. Ngingas Selatan No.31, Waru, Sidoarjo atau via WhatsApp 0812-5989-6884 untuk penawaran grosir, satuan, kontrak industri & jasa fabrikasi.',
                'keywords' => 'kontak pt borneo iban jaya perkasa, alamat pabrik ngingas waru sidoarjo, whatsapp 081259896884',
            ],
        ];

        foreach ($seo as $page => $data) {
            Setting::set('meta_title_'    . $page, $data['title'],    'text',     'seo');
            Setting::set('meta_desc_'     . $page, $data['desc'],     'textarea', 'seo');
            Setting::set('meta_keywords_' . $page, $data['keywords'], 'text',     'seo');
        }

        // 2. GEO & Local SEO Precision Data (Jl. Ngingas Selatan No.31, Waru, Sidoarjo)
        $geoSettings = [
            'address_city_name'     => 'Sidoarjo',
            'address_province_name' => 'Jawa Timur',
            'address_street_full'   => 'Jl. Ngingas Selatan No.31, Ngingas, Kec. Waru, Kabupaten Sidoarjo, Jawa Timur 61256',
            'address_postal_code'   => '61256',
            'phone_international'   => '+6281259896884',
            'geo_latitude'          => '-7.3563',
            'geo_longitude'         => '112.7478',
            'google_maps_url'       => 'https://maps.app.goo.gl/u5rqwb9sovjyFbzj6',
            'address_city'          => 'Sidoarjo',
            'address_province'      => 'Jawa Timur',
            'address_full'          => 'Jl. Ngingas Selatan No.31, Ngingas, Kec. Waru, Kabupaten Sidoarjo, Jawa Timur 61256',
            'address_street'        => 'Jl. Ngingas Selatan No.31, Ngingas, Kec. Waru',
            'address_postal'        => '61256',
            'email'                 => 'pt.borneoibanjayaperkasa@gmail.com',
            'phone'                 => '(031) 8559-7449',
            'company_whatsapp'      => '081259896884',
        ];

        foreach ($geoSettings as $key => $val) {
            Setting::set($key, $val, 'text', 'seo');
        }

        // 3. AEO (AI Engine Optimization) & E-E-A-T Entity Graph
        $knowsAbout = 'Manufaktur Komponen Logam, Seal Spacer, Long Screw, Bracket TV, Bracket AC, Engsel Pintu Besi, Alat Teknik & Perkakas, Part Otomotif & Motor, Part Sound System, Jasa Potong Logam, Jasa Plong Punching, Jasa Tekuk Bending, Jasa Swaging Pipa, Fabrikasi Logam Custom, Kontrak Industri';

        $aeoSettings = [
            'seo_same_as_urls'    => '',
            'seo_business_type'   => '["LocalBusiness", "WholesaleStore", "GeneralContractor"]',
            'seo_price_range'     => 'Rp10.000 - Rp500.000.000',
            'seo_area_served'     => 'Sidoarjo, Surabaya, Jawa Timur, Jakarta, Jawa Barat, Jawa Tengah, Kalimantan, Sulawesi, Seluruh Indonesia',
            'seo_slogan'          => 'Presisi Manufaktur Logam, Kualitas Tanpa Kompromi',
            'seo_founding_date'   => '2007',
            'seo_founder_name'    => 'P. Mashudi',
            'company_legal_name'  => 'PT Borneo Iban Jaya Perkasa',
            'seo_knows_about'     => $knowsAbout,
            'seo_rating_value'    => '5.0',
            'seo_rating_count'    => '150',
            'seo_opening_days'    => 'Monday,Tuesday,Wednesday,Thursday,Friday',
            'seo_opening_time'    => '08:00',
            'seo_closing_time'    => '17:00',
            'footer_social_ig'    => '',
            'social_instagram'    => '',
            'footer_social_tiktok'=> '',
            'social_tiktok'       => '',
            'footer_social_fb'    => '',
            'social_facebook'     => '',
            'footer_social_yt'    => '',
            'social_youtube'      => '',
        ];

        foreach ($aeoSettings as $key => $val) {
            Setting::set($key, $val, 'text', 'seo');
        }

        // 4. AEO FAQ Schema (3 FAQ ringkas & padat)
        $faqs = [
            [
                'question' => 'Bisa beli grosir maupun satuan?',
                'answer'   => 'Ya, kami melayani pembelian satuan, grosir partai besar, serta produksi kontrak industri dengan pengiriman ke seluruh Indonesia.',
                'show'     => '1',
            ],
            [
                'question' => 'Jasa fabrikasi apa saja yang tersedia?',
                'answer'   => 'Tersedia jasa potong, plong (punching), tekuk (bending), swaging/tiruskan pipa, serta pesanan produk custom sesuai gambar kerja.',
                'show'     => '1',
            ],
            [
                'question' => 'Bagaimana cara konsultasi & pemesanan?',
                'answer'   => 'Hubungi WhatsApp 0812-5989-6884, telepon (031) 8559-7449, atau kunjungi Jl. Ngingas Selatan No.31, Waru, Sidoarjo.',
                'show'     => '1',
            ],
        ];

        $faqJson = json_encode($faqs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        Setting::set('seo_faq_json', $faqJson, 'textarea', 'seo');
        Setting::set('contact_faq_json', $faqJson, 'textarea', 'seo');

        if ($this->command) {
            $this->command->info('SEO, AEO & GEO FAQ settings successfully seeded for PT Borneo Iban Jaya Perkasa.');
        }
    }
}

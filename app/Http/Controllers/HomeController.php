<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Service;
use App\Models\GalleryProject;
use App\Models\Article;
use App\Models\Client;
use App\Models\Testimonial;
use App\Models\WaSetting;
use App\Models\HeroSlide;

class HomeController extends Controller
{
    public function index()
    {
        $settings     = Setting::getAllAsArray();

        // Product Catalog custom display settings (rows, columns, latest vs manual)
        $displayType  = $settings['product_display_type'] ?? 'latest';
        $gridRows     = max(1, (int)($settings['product_grid_rows'] ?? 2));
        $gridCols     = max(1, (int)($settings['product_grid_cols'] ?? 4));
        $limit        = $gridRows * $gridCols;

        if ($displayType === 'manual' && !empty($settings['product_manual_ids'])) {
            $manualIds = is_array($settings['product_manual_ids'])
                ? $settings['product_manual_ids']
                : json_decode($settings['product_manual_ids'], true);

            if (!empty($manualIds) && is_array($manualIds)) {
                $products = Service::active()
                    ->whereIn('id', $manualIds)
                    ->get()
                    ->sortBy(function ($item) use ($manualIds) {
                        return array_search($item->id, $manualIds);
                    })
                    ->values()
                    ->take($limit);
            } else {
                $products = Service::active()->latest()->limit($limit)->get();
            }
        } else {
            $products = Service::active()->latest()->limit($limit)->get();
        }
        $gallery      = GalleryProject::active()->ordered()->limit(8)->get();
        $articles     = Article::published()->latest('published_at')->latest('id')->limit(6)->get();
        $clients      = Client::active()->ordered()->get();
        $testimonials = Testimonial::active()->ordered()->get()->unique('name');
        $wa           = WaSetting::primary();
        $heroSlides   = HeroSlide::active()->ordered()->limit(5)->get();

        if ($heroSlides->count() === 0) {
            HeroSlide::create([
                'title'        => "Presisi Manufaktur Logam,\nKualitas Tanpa Kompromi",
                'subtitle'     => 'PT Borneo Iban Jaya Perkasa',
                'description'  => 'Perusahaan kontraktor industri, perdagangan grosir & satuan, serta jasa fabrikasi logam terpercaya di Indonesia sejak 2007.',
                'tags'         => 'Seal Spacer, Long Screw, Bracket TV, Pedal Rem, Fabrikasi Logam',
                'stat_1_value' => '2007',
                'stat_1_label' => 'Berdiri Sejak',
                'stat_2_value' => '3 Pilar',
                'stat_2_label' => 'Industri, Dagang & Jasa',
                'stat_3_value' => 'Custom',
                'stat_3_label' => 'Kontrak & Pesanan Khusus',
                'order'        => 1,
                'is_active'    => true,
                'image'        => null,
            ]);
            HeroSlide::create([
                'title'        => "Solusi Kontrak Industri,\nPerdagangan & Produk Custom",
                'subtitle'     => 'Presisi | Andal | Harga Produsen',
                'description'  => 'Memproduksi komponen kontrak (Seal Spacer, Long Screw, Panggangan), part otomotif & motor, perkakas tukang, hingga part sound system.',
                'tags'         => 'Kontrak Industri, Otomotif & Motor, Perkakas, Konstruksi, Audio',
                'stat_1_value' => '2019',
                'stat_1_label' => 'Resmi Berbadan PT',
                'stat_2_value' => 'NIB',
                'stat_2_label' => 'Legalitas Resmi Pemerintah',
                'stat_3_value' => 'Nasional',
                'stat_3_label' => 'Jangkauan Pengiriman',
                'order'        => 2,
                'is_active'    => true,
                'image'        => null,
            ]);
            HeroSlide::create([
                'title'        => "Jasa Fabrikasi Logam:\nPotong, Plong, Tekuk & Swaging",
                'subtitle'     => 'Layanan Pemrosesan Logam Terpadu',
                'description'  => 'Didukung layanan pengerjaan logam profesional untuk kebutuhan industri, konstruksi, dan manufaktur custom dengan hasil presisi.',
                'tags'         => 'Jasa Potong, Jasa Plong, Jasa Tekuk, Swaging Pipa',
                'stat_1_value' => '4-in-1',
                'stat_1_label' => 'Layanan Fabrikasi',
                'stat_2_value' => 'ATPM',
                'stat_2_label' => 'Dealer & Bengkel Umum',
                'stat_3_value' => '24 Jam',
                'stat_3_label' => 'Siap Konsultasi',
                'order'        => 3,
                'is_active'    => true,
                'image'        => null,
            ]);
            $heroSlides = HeroSlide::active()->ordered()->limit(5)->get();
        }

        $comp    = Setting::get('company_name', config('app.name'));
        $tagline = Setting::get('company_tagline', '');
        $seo = [
            'title'       => $settings['meta_title_home'] ?? ($comp . ($tagline ? ' — ' . $tagline : '')),
            'description' => $settings['meta_desc_home']  ?? ($tagline ?: $comp),
            'keywords'    => $settings['meta_keywords_home'] ?? '',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('favicon.ico')),
            'canonical'   => route('home'),
        ];

        return view('home.index', compact('settings', 'products', 'gallery', 'articles', 'clients', 'testimonials', 'wa', 'seo', 'heroSlides'));
    }
}

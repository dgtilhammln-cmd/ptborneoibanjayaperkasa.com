<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\WaSetting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $settings = Setting::getAllAsArray();
        $wa       = WaSetting::primary();

        $comp    = Setting::get('company_name', config('app.name'));
        $tagline = Setting::get('company_tagline', '');

        $seo = [
            'title'       => $settings['meta_title_contact'] ?? ('Hubungi Kami | ' . $comp),
            'description' => $settings['meta_desc_contact'] ?? ($tagline ?: ('Hubungi ' . $comp . ' untuk konsultasi dan informasi lebih lanjut.')),
            'keywords'    => $settings['meta_keywords_contact'] ?? '',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => route('contact'),
        ];

        $defaultFaqs = [
            [
                'q' => 'Bisa beli grosir maupun satuan?',
                'a' => 'Ya, kami melayani pembelian satuan, grosir partai besar, serta produksi kontrak industri dengan pengiriman ke seluruh Indonesia.'
            ],
            [
                'q' => 'Jasa fabrikasi apa saja yang tersedia?',
                'a' => 'Tersedia jasa potong, plong (punching), tekuk (bending), swaging/tiruskan pipa, serta pesanan produk custom sesuai gambar kerja.'
            ],
            [
                'q' => 'Bagaimana cara konsultasi atau meminta penawaran harga?',
                'a' => 'Hubungi WhatsApp 0812-5989-6884, telepon (031) 8559-7449, atau kunjungi Jl. Ngingas Selatan No.31, Ngingas, Kec. Waru, Sidoarjo.'
            ]
        ];

        $rawContactFaqs = $settings['contact_faq_json'] ?? null;
        $faq = [];
        if (!empty($rawContactFaqs)) {
            $parsed = is_string($rawContactFaqs) ? json_decode($rawContactFaqs, true) : $rawContactFaqs;
            if (is_array($parsed) && count($parsed) > 0) {
                foreach (array_slice($parsed, 0, 5) as $item) {
                    $q = $item['q'] ?? ($item['question'] ?? '');
                    $a = $item['a'] ?? ($item['answer'] ?? '');
                    $show = $item['show'] ?? '1';
                    if (!empty($q) && !empty($a) && ($show == '1' || $show === true || $show === 'on')) {
                        $faq[] = ['q' => $q, 'a' => $a];
                    }
                }
            }
        }

        if (empty($faq)) {
            $faq = $defaultFaqs;
        }

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'FAQPage',
            'mainEntity' => collect($faq)->map(fn($f) => [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ])->toArray(),
        ]);

        return view('contact.index', compact('settings', 'wa', 'seo', 'faq', 'schema'));
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|min:2|max:100',
            'company'   => 'nullable|max:100',
            'email'     => 'required|email|max:100',
            'phone'     => 'required|min:8|max:20',
            'product'   => 'nullable|max:100',
            'message'   => 'required|min:10|max:2000',
        ]);

        // Log to database (analytics)
        \App\Models\AnalyticsEvent::record('contact_form', route('contact'), [
            'page_title' => 'Contact Form - ' . $validated['name'],
        ]);

        return back()->with('success', 'Pesan Anda berhasil dikirim! Tim kami akan menghubungi Anda segera. Atau langsung chat via WhatsApp untuk respon lebih cepat.');
    }
}

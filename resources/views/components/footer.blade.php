{{-- ═════════════════════════════════════════════════════════════════════
GEOMETRIC INDUSTRIAL FOOTER COMPONENT
100% Matches Reference Design (Map Embed + Red CTA + Industrial Body + Red Bottom Bar)
═════════════════════════════════════════════════════════════════════ --}}
@php
    $s = \App\Models\Setting::getAllAsArray();
    $companyName = $s['company_name'] ?? 'Panca Jaya Equipment';

    // 1. Google Maps Embed URL (Jl. Ambengan 1P-Q, Surabaya)
    $mapsEmbed = !empty($s['maps_embed']) ? $s['maps_embed'] : 'https://www.google.com/maps?q=-7.2559626,112.7495876&hl=id&z=17&output=embed';
    $mapsHeight = !empty($s['footer_maps_height']) ? (int) $s['footer_maps_height'] : 480;
    $mapsFilter = $s['footer_maps_filter'] ?? 'grayscale';

    // 2. Red Floating CTA Banner
    $ctaTitle = !empty($s['footer_cta_title']) ? $s['footer_cta_title'] : 'Hubungi Kami untuk Konsultasi Gratis & Penawaran Harga';
    $ctaPhone = !empty($s['footer_cta_phone']) ? $s['footer_cta_phone'] : (!empty($s['phone']) ? $s['phone'] : '+62 821-3400-0565');
    $ctaEmailRaw = !empty($s['footer_cta_email']) ? $s['footer_cta_email'] : (!empty($s['email']) ? $s['email'] : 'info@pancajayaequipment.com');
    $ctaEmail = str_ireplace('pancajayaequipment.hvmdigital.id', 'pancajayaequipment.com', $ctaEmailRaw);

    // WA Setting
    $wa = \App\Models\WaSetting::primary() ?? \App\Models\WaSetting::where('is_active', true)->first();
    $waNumber = $wa?->nomor_wa ?? ($s['company_whatsapp'] ?? ($s['phone'] ?? '6282134000565'));
    $cleanWa = preg_replace('/[^0-9]/', '', $waNumber);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $displayPhone = preg_replace('/^62(\d{3})(\d{4})(\d+)$/', '+62 $1-$2-$3', $cleanWa) ?: ('+' . $cleanWa);
    $defaultWaUrl = 'https://wa.me/' . $cleanWa . '?text=' . urlencode('Halo Panca Jaya Equipment, saya ingin konsultasi peralatan bengkel.');
    $ctaWaUrl = !empty($s['footer_cta_wa_url']) ? $s['footer_cta_wa_url'] : $defaultWaUrl;
    $ctaWaLabel = !empty($s['footer_cta_wa_label']) ? $s['footer_cta_wa_label'] : 'WHATSAPP';

    $ctaEmailUrl = (!empty($s['footer_cta_email_url']) && !str_contains($s['footer_cta_email_url'], 'mse.co.id')) ? $s['footer_cta_email_url'] : ('mailto:' . $ctaEmail);
    $ctaEmailLabel = !empty($s['footer_cta_email_label']) ? $s['footer_cta_email_label'] : 'EMAIL';
    $ctaBg = !empty($s['footer_cta_bg']) ? $s['footer_cta_bg'] : '#0084ff';

    // 3. Col 1: Brand, Bio, Socials, Engineer
    $footerLogo = !empty($s['footer_logo']) ? $s['footer_logo'] : (!empty($s['logo']) ? $s['logo'] : 'images/footer-logo-mse.png');
    $footerBio = !empty($s['footer_brand_bio']) ? $s['footer_brand_bio'] : (!empty($s['footer_desc']) ? $s['footer_desc'] : "Distributor peralatan bengkel otomotif, peralatan teknik, industrial, dan suku cadang terpercaya di Indonesia sejak 2004.");

    // Centralized Social Media (max 4, synced with Navbar)
    $candidateSocials = [
        [
            'type'  => 'wa',
            'title' => 'WhatsApp',
            'show'  => ($s['show_social_wa'] ?? '1') === '1',
            'url'   => $wa?->nomor_wa ? ('https://wa.me/' . $cleanWa) : ($s['footer_social_wa'] ?? ($s['company_whatsapp'] ?? ('https://wa.me/' . $cleanWa))),
        ],
        [
            'type'  => 'instagram',
            'title' => 'Instagram',
            'show'  => ($s['show_social_ig'] ?? '1') === '1',
            'url'   => $s['footer_social_ig'] ?? ($s['instagram'] ?? 'https://instagram.com/pje_sby'),
        ],
        [
            'type'  => 'tiktok',
            'title' => 'TikTok',
            'show'  => ($s['show_social_tiktok'] ?? '1') === '1',
            'url'   => $s['footer_social_tiktok'] ?? ($s['tiktok'] ?? 'https://tiktok.com/@pancajayaequipment'),
        ],
        [
            'type'  => 'facebook',
            'title' => 'Facebook',
            'show'  => ($s['show_social_fb'] ?? '0') === '1',
            'url'   => $s['footer_social_fb'] ?? ($s['facebook'] ?? ''),
        ],
        [
            'type'  => 'linkedin',
            'title' => 'LinkedIn',
            'show'  => ($s['show_social_linkedin'] ?? '0') === '1',
            'url'   => $s['footer_social_linkedin'] ?? ($s['linkedin'] ?? ''),
        ],
        [
            'type'  => 'youtube',
            'title' => 'YouTube',
            'show'  => ($s['show_social_youtube'] ?? '0') === '1',
            'url'   => $s['footer_social_youtube'] ?? ($s['youtube'] ?? ''),
        ],
        [
            'type'  => 'twitter',
            'title' => 'X (Twitter)',
            'show'  => ($s['show_social_twitter'] ?? '0') === '1',
            'url'   => $s['footer_social_twitter'] ?? ($s['twitter'] ?? ''),
        ],
    ];

    $activeSosmedList = [];
    foreach ($candidateSocials as $soc) {
        if ($soc['show'] && !empty(trim($soc['url'] ?? ''))) {
            $formattedUrl = $soc['url'];
            if ($soc['type'] === 'wa') {
                if (!str_starts_with($formattedUrl, 'http')) {
                    $cWa = preg_replace('/[^0-9]/', '', $formattedUrl);
                    if (str_starts_with($cWa, '0')) { $cWa = '62' . substr($cWa, 1); }
                    $formattedUrl = 'https://wa.me/' . $cWa;
                }
            }
            $soc['href'] = $formattedUrl;
            $activeSosmedList[] = $soc;
            if (count($activeSosmedList) >= 4) {
                break;
            }
        }
    }

    $engineerImg = !empty($s['footer_engineer_image']) ? $s['footer_engineer_image'] : 'images/footer-engineer-transparent.png';
    $showEngineer = ($s['footer_engineer_show'] ?? '1') === '1';

    // 4. Columns: Useful Links & Quick Services (Bahasa Indonesia & Canonical URLs)
    $col1Title = !empty($s['footer_col_1_title']) ? $s['footer_col_1_title'] : 'Akses Cepat';
    $defaultCol1Raw = "Tentang Kami | /about\nKatalog Produk | /product\nGaleri Proyek | /gallery\nPeralatan Kerja | /equipment\nArtikel & Berita | /articles\nHubungi Kami | /contact";
    $col1Raw = !empty($s['footer_col_1_links']) ? $s['footer_col_1_links'] : $defaultCol1Raw;
    if (!str_contains(strtolower($col1Raw), 'equipment')) {
        $col1Raw .= "\nPeralatan Kerja | /equipment";
    }

    $col2Title = !empty($s['footer_col_2_title']) ? $s['footer_col_2_title'] : 'Kategori Utama';
    $defaultCol2Raw = "Two Post Lift | /products/two-post-lift-556588\nFour Post Lift | /products/four-post-lift-556594\nMesin Pembuka Ban | /products/mesin-pembuka-ban-tyre-changer-556669\nMesin Balancing | /products/mesin-balancing-wheel-balancer-556657\nMesin Spooring | /products/mesin-spooring-wheel-alignment-556680";
    $col2Raw = (!empty($s['footer_col_2_links']) && str_contains($s['footer_col_2_links'], '/products/'))
        ? $s['footer_col_2_links']
        : $defaultCol2Raw;

    // Helper parser for link lists
    $parseLinks = function ($text) {
        $lines = explode("\n", str_replace("\r", "", (string) $text));
        $res = [];
        foreach ($lines as $line) {
            $line = trim($line);
            if (!$line)
                continue;
            $parts = explode('|', $line, 2);
            $lbl = trim(ltrim(trim($parts[0]), '-'));
            $url = isset($parts[1]) ? trim($parts[1]) : '#';
            $res[] = ['label' => $lbl, 'url' => $url];
        }
        return $res;
    };
    $col1Links = $parseLinks($col1Raw);
    $col2Links = $parseLinks($col2Raw);

    // 5. Column 4: Contact Info
    $col3Title = !empty($s['footer_col_3_title']) ? $s['footer_col_3_title'] : 'Kontak & Lokasi';
    $contactAddress = !empty($s['footer_contact_address']) ? $s['footer_contact_address'] : (!empty($s['address_full']) ? $s['address_full'] : 'Jl. Ambengan 1P-Q, Kompleks Pertokoan Ambengan Indah, Kel. Ketabang, Kec. Genteng, Surabaya 60272, Jawa Timur');
    $contactHours = !empty($s['footer_contact_hours']) ? $s['footer_contact_hours'] : "Senin - Jumat: 08:00 - 17:00 WIB\nSabtu: 08:00 - 15:00 WIB";

    // 6. Footer Colors & Bottom Bar
    $footerBgColor = !empty($s['footer_bg_color']) ? $s['footer_bg_color'] : '#FFFFFF';
    $bottomBgColor = !empty($s['footer_bottom_bg']) ? $s['footer_bottom_bg'] : '#0084ff';
    $footerCopyright = !empty($s['footer_copyright']) ? $s['footer_copyright'] : ('© 2004-' . date('Y') . ' Panca Jaya Equipment (PJE Group). All rights reserved.');

    $defaultBottomLinks = "Syarat & Ketentuan | /terms-and-conditions\nKebijakan Privasi | /privacy-policy\nHubungi Kami | /contact";
    $bottomLinksRaw = !empty($s['footer_bottom_links']) ? $s['footer_bottom_links'] : $defaultBottomLinks;
    $bottomLinks = $parseLinks($bottomLinksRaw);

    // Clean phone for tel link
    $cleanCtaPhone = preg_replace('/[^0-9+]/', '', $ctaPhone);
@endphp

<style>
    /* ══════════════════════════════════════════════════
       MSE GEOMETRIC INDUSTRIAL FOOTER STYLES
       ══════════════════════════════════════════════════ */
    .mse-footer-wrapper {
        position: relative;
        width: 100%;
        background:
            {{ $footerBgColor }}
        ;
        overflow: hidden;
        font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }

    /* ── 1. GOOGLE MAPS EMBED ───────────────────────── */
    .mse-footer-map-wrap {
        width: 100%;
        height: {{ max(480, (int) $mapsHeight) }}px;
        min-height: 450px;
        position: relative;
        background: #1E293B;
        overflow: hidden;
        z-index: 1;
    }

    .mse-footer-map-iframe {
        width: 100%;
        height: 100%;
        border: 0;
        display: block;
        @if($mapsFilter === 'grayscale')
            filter: grayscale(100%) contrast(92%) brightness(96%);
        @endif
    }

    /* ── 2. TRANSITION WINGS & FLOATING RED CTA (Identik 100% Image 2) ─────── */
    .mse-footer-transition-wrap {
        position: relative;
        width: 100%;
        z-index: 20;
        margin-top: -85px;
        /* Floats bottom of banner smoothly over Google Maps with ample visible map above */
    }

    /* Industrial Angled Wings Cutout rising from the black footer behind the lower half of banner */
    .mse-footer-angled-backdrop {
        position: absolute;
        top: 85px;
        /* Starts ~60% down the banner - NO BLACK ROOF ABOVE BANNER! */
        bottom: 0;
        left: 0;
        right: 0;
        background: {{ $footerBgColor }};
        -webkit-clip-path: polygon(0 38px, 6% 0, 94% 0, 100% 38px, 100% 100%, 0 100%);
        clip-path: polygon(0 38px, 6% 0, 94% 0, 100% 38px, 100% 100%, 0 100%);
        z-index: 1;
        pointer-events: none;
    }

    .mse-footer-cta-container {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 1.25rem;
        position: relative;
        z-index: 5;
    }

    /* Floating CTA Box - Curved */
    .mse-footer-cta-banner {
        background: linear-gradient(135deg, {{ $ctaBg }} 0%, #0066CC 100%);
        border-radius: 22px;
        padding: 2.25rem 3.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2rem;
        box-shadow: 0 18px 40px rgba(0, 132, 255, 0.25);
        position: relative;
        z-index: 10;
        min-height: 145px;
    }

    .mse-footer-cta-left {
        display: flex;
        align-items: center;
        gap: 1.75rem;
        flex: 1;
    }

    /* Circle Phone Icon Badge */
    .mse-footer-cta-icon-circle {
        width: 62px;
        height: 62px;
        border: 2.5px solid #FFFFFF;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .mse-footer-cta-banner:hover .mse-footer-cta-icon-circle {
        transform: scale(1.06) rotate(-6deg);
    }

    .mse-footer-cta-info {
        display: flex;
        flex-direction: column;
    }

    .mse-footer-cta-title {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(1.25rem, 2.3vw, 1.55rem);
        font-weight: 700;
        color: #ffffff;
        line-height: 1.28;
        margin: 0 0 0.65rem 0;
        letter-spacing: -0.01em;
    }

    .mse-footer-cta-contacts {
        display: flex;
        align-items: center;
        gap: 2rem;
        flex-wrap: wrap;
    }

    .mse-footer-cta-contact-link {
        font-family: 'Montserrat', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #ffffff;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.92rem;
        transition: opacity 0.2s;
    }

    .mse-footer-cta-contact-link:hover {
        opacity: 0.85;
    }

    /* CTA Buttons Right */
    .mse-footer-cta-right {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-shrink: 0;
    }

    .mse-footer-pill-btn {
        font-family: 'Montserrat', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.82rem 1.85rem;
        border-radius: 9999px;
        font-weight: 700;
        font-size: 0.82rem;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        white-space: nowrap;
    }

    /* WhatsApp Button - White Pill */
    .mse-footer-btn-wa {
        background: #FFFFFF;
        color: #0F172A;
        border: 2px solid #FFFFFF;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.14);
    }

    .mse-footer-btn-wa:hover {
        background: #F8FAFC;
        border-color: #F8FAFC;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.2);
        color: #0066CC;
    }

    /* Email Button - White Outline Pill */
    .mse-footer-btn-email {
        background: transparent;
        color: #ffffff;
        border: 1.8px solid #ffffff;
    }

    .mse-footer-btn-email:hover {
        background: #ffffff;
        color: {{ $ctaBg }};
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(255, 255, 255, 0.25);
    }

    /* ── 3. FOOTER MAIN BODY (4 COLUMNS) ────────────── */
    .mse-footer-body {
        background: {{ $footerBgColor }};
        color: #94A3B8;
        padding: 2.5rem 1.25rem 5rem;
        position: relative;
    }

    .mse-footer-container {
        max-width: 1080px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.45fr 1fr 1fr 1.35fr;
        gap: 3.5rem;
        position: relative;
        align-items: start;
    }

    /* Col 1: Brand & Bio */
    .mse-footer-col-brand {
        position: relative;
    }

    .mse-footer-logo-wrap {
        display: block;
        margin-bottom: 1.35rem;
    }

    .mse-footer-logo-img {
        max-width: 52px;
        max-height: 52px;
        object-fit: contain;
        display: block;
        border-radius: 4px;
    }

    .mse-footer-logo-box {
        width: 48px;
        height: 48px;
        border: 2px solid #0084ff;
        background: #FFFFFF;
        color: #0084ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        letter-spacing: -0.05em;
        border-radius: 4px;
    }

    .mse-footer-bio {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.875rem;
        line-height: 1.7;
        color: #475569;
        margin: 0 0 1.5rem 0;
        max-width: 320px;
        font-weight: 400;
    }

    .mse-footer-socials {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        margin-bottom: 1rem;
    }

    .mse-footer-soc-circle {
        width: 38px;
        height: 38px;
        border: 1.5px solid #CBD5E1;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0F172A;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .mse-footer-soc-circle:hover {
        border-color: #0084ff;
        background: #0084ff;
        color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 132, 255, 0.35);
    }

    /* Cutout Lady Engineer Photo */
    .mse-footer-engineer-wrap {
        position: absolute;
        bottom: -72px;
        left: -32px;
        width: 145px;
        pointer-events: none;
        z-index: 15;
    }

    .mse-footer-engineer-img {
        width: 100%;
        height: auto;
        display: block;
        filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.6));
    }

    /* Col Headings */
    .mse-footer-col-title {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 1.5rem 0;
        letter-spacing: -0.01em;
    }

    /* Links Lists */
    .mse-footer-link-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .mse-footer-link-list a {
        font-family: 'Montserrat', sans-serif;
        color: #475569;
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        transition: all 0.2s ease;
        display: inline-block;
    }

    .mse-footer-link-list a:hover {
        color: #0084ff;
        transform: translateX(4px);
    }

    /* Col 4: Contact Info Details */
    .mse-footer-contact-row {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
        margin-bottom: 1.15rem;
        font-size: 0.875rem;
        align-items: flex-start;
    }

    .mse-footer-contact-lbl {
        font-family: 'Montserrat', sans-serif;
        color: #64748B;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .mse-footer-contact-val {
        font-family: 'Montserrat', sans-serif;
        color: #0F172A;
        font-weight: 500;
        font-size: 0.875rem;
        line-height: 1.65;
        word-break: break-word;
    }

    .mse-footer-mini-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin-top: 0.45rem;
        padding: 0.32rem 0.72rem;
        border-radius: 8px;
        border: 1px solid #E2E8F0;
        background: #F8FAFC;
        color: #334155;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.72rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .mse-footer-mini-btn:hover {
        border-color: #0084FF;
        background: #EFF6FF;
        color: #0084FF;
        transform: translateY(-1px);
    }

    /* ── 4. FOOTER BOTTOM RED BAR ───────────────────── */
    .mse-footer-bottom-bar {
        background: {{ $bottomBgColor }};
        color: #ffffff;
        padding: 1.15rem 1.25rem;
        position: relative;
        z-index: 10;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .mse-footer-bottom-container {
        max-width: 1080px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        position: relative;
    }

    .mse-footer-copyright {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.825rem;
        font-weight: 500;
        color: #ffffff;
        letter-spacing: 0.01em;
    }

    .mse-footer-bottom-right-wrap {
        display: flex;
        align-items: center;
        gap: 2rem;
    }

    .mse-footer-legal-links {
        display: flex;
        align-items: center;
        gap: 1.75rem;
    }

    .mse-footer-legal-links a {
        font-family: 'Montserrat', sans-serif;
        color: #ffffff;
        font-size: 0.825rem;
        font-weight: 500;
        text-decoration: none;
        transition: opacity 0.2s;
        white-space: nowrap;
    }

    .mse-footer-legal-links a:hover {
        opacity: 0.85;
        text-decoration: underline;
    }

    /* Floating Scroll To Top Circle Button */
    .mse-footer-backtop {
        width: 44px;
        height: 44px;
        background: #0084ff;
        border: 2px solid rgba(255, 255, 255, 0.45);
        border-radius: 50%;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.35);
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        flex-shrink: 0;
    }

    .mse-footer-backtop:hover {
        background: #0084ff;
        border-color: #ffffff;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
    }

    /* ══════════════════════════════════════════════════
       RESPONSIVE MOBILE FRIENDLY
       ══════════════════════════════════════════════════ */
    @media (max-width: 1024px) {
        .mse-footer-container {
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
        }

        .mse-footer-engineer-wrap {
            display: none;
            /* Hide cutout on mid & small screens to preserve pristine mobile UX */
        }
    }

    @media (max-width: 860px) {
        .mse-footer-map-wrap {
            height: 380px !important;
            min-height: 350px !important;
        }

        .mse-footer-transition-wrap {
            margin-top: -65px;
        }

        .mse-footer-angled-backdrop {
            display: none;
        }

        .mse-footer-cta-banner {
            flex-direction: column;
            align-items: stretch;
            padding: 1.45rem 1.25rem;
            margin-top: 0;
            gap: 1.25rem;
            border-radius: 0;
        }

        .mse-footer-cta-left {
            flex-direction: row;
            align-items: center;
            gap: 1rem;
            width: 100%;
        }

        .mse-footer-cta-icon-circle {
            width: 50px;
            height: 50px;
            min-width: 50px;
            border-width: 2px;
            flex-shrink: 0;
        }

        .mse-footer-cta-icon-circle svg {
            width: 22px;
            height: 22px;
        }

        .mse-footer-cta-info {
            flex: 1;
            min-width: 0;
        }

        .mse-footer-cta-title {
            font-size: clamp(0.95rem, 3.8vw, 1.12rem);
            font-weight: 700;
            line-height: 1.25;
            margin: 0;
            letter-spacing: -0.01em;
        }

        .mse-footer-cta-contacts {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.65rem;
        }

        .mse-footer-cta-right {
            width: 100%;
            flex-direction: column;
            gap: 0.75rem;
        }

        .mse-footer-pill-btn {
            width: 100%;
            justify-content: center;
            padding: 0.85rem 1.25rem;
            font-weight: 700;
        }

        .mse-footer-body {
            padding: 2.5rem 1.25rem 3.5rem;
        }
    }

    @media (max-width: 640px) {
        .mse-footer-container {
            grid-template-columns: 1fr;
            gap: 2.25rem;
        }

        .mse-footer-bottom-container {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 1.25rem;
        }

        .mse-footer-bottom-right-wrap {
            flex-direction: column;
            gap: 1.25rem;
            width: 100%;
        }

        .mse-footer-legal-links {
            flex-wrap: wrap;
            justify-content: center;
            gap: 1rem 1.25rem;
        }
    }
</style>

{{-- ══════════════════════════════════════════════════
HTML MARKUP - INDUSTRIAL FOOTER
══════════════════════════════════════════════════ --}}
<footer class="mse-footer-wrapper" role="contentinfo">

    {{-- 1. Full-Width Google Maps Embed (Lazy Loaded on Scroll) --}}
    <div class="mse-footer-map-wrap" id="mse-footer-map-container">
        <iframe data-src="{{ $mapsEmbed }}" class="mse-footer-map-iframe" loading="lazy" allowfullscreen
            referrerpolicy="no-referrer-when-downgrade" title="Lokasi Kantor {{ $companyName }}"></iframe>
    </div>
    <script>
    (function(){
        const mapWrap = document.getElementById('mse-footer-map-container');
        if (!mapWrap) return;
        const iframe = mapWrap.querySelector('iframe');
        if (!iframe) return;
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries, obs) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (iframe.dataset.src) {
                            iframe.src = iframe.dataset.src;
                            iframe.removeAttribute('data-src');
                        }
                        obs.unobserve(mapWrap);
                    }
                });
            }, { rootMargin: '300px' });
            observer.observe(mapWrap);
        } else {
            iframe.src = iframe.dataset.src;
        }
    })();
    </script>

    {{-- 2. Transition Bridge & Red Industrial Floating CTA Banner (Identik 100% Image 2) --}}
    @if(($s['section_show_footer_cta'] ?? '1') === '1')
        <div class="mse-footer-transition-wrap">
            {{-- The Black Angled Shape Wings behind/below the banner --}}
            <div class="mse-footer-angled-backdrop"></div>

            <div class="mse-footer-cta-container">
                <div class="mse-footer-cta-banner">
                    {{-- Left: Circle Phone Badge + Title + Contacts --}}
                    <div class="mse-footer-cta-left">
                        <div class="mse-footer-cta-icon-circle">
                            <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <path
                                    d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.5 12.05a19.79 19.79 0 01-3.07-8.67A2 2 0 012.41 1.5h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.91 9.4a16 16 0 006.69 6.69l1.27-.76a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z" />
                            </svg>
                        </div>
                        <div class="mse-footer-cta-info">
                            <p class="mse-footer-cta-title" style="margin:0;">
                                @if(str_contains($ctaTitle, 'dan Informasi'))
                                    {!! str_replace('dan Informasi', '<br>dan Informasi', e($ctaTitle)) !!}
                                @else
                                    {{ $ctaTitle }}
                                @endif
                            </p>

                        </div>
                    </div>

                    {{-- Right: WhatsApp Pill & Email Pill --}}
                    <div class="mse-footer-cta-right">
                        <a href="{{ $ctaWaUrl }}" target="_blank" rel="noopener"
                            class="mse-footer-pill-btn mse-footer-btn-wa">
                            <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                            </svg>
                            <span>{{ $ctaWaLabel }}</span>
                        </a>
                        <a href="{{ $ctaEmailUrl }}" class="mse-footer-pill-btn mse-footer-btn-email">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,12 2,6" />
                            </svg>
                            <span>{{ $ctaEmailLabel }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- 3. Main Footer Body (Dark Obsidian + Royal Blue Radial Glow, 3-Col Reference Layout) --}}
    <style>
        .bijp-footer-glow-wrap {
            position: relative;
            background:
                radial-gradient(ellipse 75% 62% at 50% 100%, rgba(29, 78, 216, 0.72) 0%, rgba(15, 38, 108, 0.48) 46%, #04060D 100%),
                #04060D;
            color: #FFFFFF;
            padding: 4.5rem 1.5rem 0;
            font-family: 'Montserrat', sans-serif;
            overflow: hidden;
        }
        .bijp-footer-inner {
            max-width: 1180px;
            margin: 0 auto;
        }
        .bijp-footer-manifesto {
            text-align: center;
            max-width: 820px;
            margin: 0 auto 4rem;
            font-size: clamp(1.25rem, 2.35vw, 1.95rem);
            font-weight: 400;
            line-height: 1.42;
            letter-spacing: -0.015em;
            color: #FFFFFF;
        }
        .bijp-footer-3col {
            display: grid;
            grid-template-columns: 1.15fr auto 1.15fr;
            gap: 2.5rem;
            align-items: center;
            padding-bottom: 4rem;
        }
        .bijp-footer-left-col {
            text-align: left;
            max-width: 340px;
        }
        .bijp-footer-text {
            font-size: 0.8rem;
            line-height: 1.65;
            color: rgba(226, 232, 240, 0.82);
            margin: 0 0 1.25rem;
        }
        .bijp-footer-nav-inline {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem 1.1rem;
            margin-bottom: 1.35rem;
        }
        .bijp-footer-nav-inline a {
            font-size: 0.78rem;
            font-weight: 600;
            color: rgba(191, 219, 254, 0.88);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .bijp-footer-nav-inline a:hover {
            color: #FFFFFF;
            text-decoration: underline;
        }
        .bijp-footer-outline-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.52rem 1.45rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.04);
            color: #FFFFFF;
            font-size: 0.76rem;
            font-weight: 600;
            text-decoration: none;
            transition: border-color 0.2s ease, background 0.2s ease;
        }
        .bijp-footer-outline-pill:hover {
            border-color: #FFFFFF;
            background: rgba(255, 255, 255, 0.12);
            color: #FFFFFF;
        }
        .bijp-footer-center-col {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .bijp-footer-white-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            padding: 0.9rem 2.35rem;
            border-radius: 999px;
            background: #FFFFFF;
            color: #0B1120 !important;
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 12px 36px rgba(59, 130, 246, 0.48), 0 0 24px rgba(255, 255, 255, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .bijp-footer-white-pill:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 42px rgba(59, 130, 246, 0.65), 0 0 28px rgba(255, 255, 255, 0.35);
            color: #0B1120 !important;
        }
        .bijp-footer-right-col {
            text-align: left;
            max-width: 360px;
            margin-left: auto;
        }
        .bijp-footer-right-block {
            margin-bottom: 1.25rem;
        }
        .bijp-footer-right-block:last-child {
            margin-bottom: 0;
        }
        .bijp-footer-right-block a {
            color: #93C5FD;
            text-decoration: underline;
        }
        .bijp-footer-right-block a:hover {
            color: #FFFFFF;
        }
        .bijp-footer-socials-dark {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-top: 0.9rem;
        }
        .bijp-footer-soc-dark {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.06);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background 0.2s ease, border-color 0.2s ease;
        }
        .bijp-footer-soc-dark:hover {
            background: #2563EB;
            border-color: #60A5FA;
            color: #FFFFFF;
        }
        .bijp-footer-bottom-dark {
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            padding: 1.25rem 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.85rem;
            font-size: 0.74rem;
            color: rgba(226, 232, 240, 0.72);
        }
        .bijp-footer-bottom-dark a {
            color: rgba(226, 232, 240, 0.86);
            text-decoration: none;
        }
        .bijp-footer-bottom-dark a:hover {
            color: #FFFFFF;
            text-decoration: underline;
        }
        .bijp-footer-legal-dark {
            display: flex;
            align-items: center;
            gap: 1.25rem;
            flex-wrap: wrap;
        }

        @media (max-width: 900px) {
            .bijp-footer-glow-wrap {
                padding: 3.5rem 1.25rem 0;
            }
            .bijp-footer-manifesto {
                margin-bottom: 2.5rem;
                font-size: 1.2rem;
            }
            .bijp-footer-3col {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 2rem;
                padding-bottom: 2.75rem;
            }
            .bijp-footer-left-col,
            .bijp-footer-right-col {
                max-width: 100%;
                margin: 0 auto;
                text-align: center;
            }
            .bijp-footer-nav-inline,
            .bijp-footer-socials-dark {
                justify-content: center;
            }
            .bijp-footer-bottom-dark {
                flex-direction: column;
                text-align: center;
            }
            .bijp-footer-legal-dark {
                justify-content: center;
            }
        }
    </style>

    <div class="bijp-footer-glow-wrap">
        <div class="bijp-footer-inner">
            <h2 class="bijp-footer-manifesto">
                {{ $companyName }} - Mitra Manufaktur Logam Sejak 2007.<br>
                Melayani kontraktor industri, perdagangan grosir &amp; satuan,<br>
                serta jasa fabrikasi presisi ke seluruh Indonesia.
            </h2>

            <div class="bijp-footer-3col">
                {{-- Left Column: Bio + Quick Links + Outline Pill --}}
                <div class="bijp-footer-left-col">
                    <p class="bijp-footer-text">
                        {{ $footerBio }}<br>
                        Legalitas resmi: SK Kemenkumham AHU-0045445.AH.01.01 Tahun 2019 · NIB 9120206942602.
                    </p>
                    <div class="bijp-footer-nav-inline">
                        <a href="{{ route('home') }}">Beranda</a>
                        <a href="{{ route('products') }}">Produk</a>
                        <a href="{{ route('services.index') }}">Jasa</a>
                        <a href="{{ route('articles') }}">Artikel</a>
                        <a href="{{ route('contact') }}">Kontak</a>
                    </div>
                    <a href="{{ route('contact') }}" class="bijp-footer-outline-pill">
                        Halaman Kontak &rarr;
                    </a>
                </div>

                {{-- Center Column: Heroic White Pill CTA --}}
                <div class="bijp-footer-center-col">
                    <a href="{{ $ctaWaUrl }}" target="_blank" rel="noopener" class="bijp-footer-white-pill">
                        Konsultasi WA
                    </a>
                </div>

                {{-- Right Column: Address + Contact + Socials --}}
                <div class="bijp-footer-right-col">
                    <div class="bijp-footer-right-block">
                        <p class="bijp-footer-text" style="margin-bottom:0.4rem;">
                            <strong>Workshop &amp; Kantor Pusat:</strong><br>
                            {{ $contactAddress }}<br>
                            <a href="https://maps.app.goo.gl/u5rqwb9sovjyFbzj6" target="_blank" rel="noopener noreferrer">Buka via Google Maps &rarr;</a>
                        </p>
                    </div>
                    <div class="bijp-footer-right-block">
                        <p class="bijp-footer-text" style="margin-bottom:0;">
                            Telp: <a href="tel:+{{ $cleanWa }}" data-track="phone">{{ $displayPhone }}</a> · WA: <a href="{{ $ctaWaUrl }}" target="_blank" rel="noopener">0812-5989-6884</a><br>
                            Email: <a href="mailto:pt.borneoibanjayaperkasa@gmail.com">pt.borneoibanjayaperkasa@gmail.com</a>
                        </p>
                        @if(count($activeSosmedList) > 0)
                            <div class="bijp-footer-socials-dark">
                                @foreach($activeSosmedList as $soc)
                                    <a href="{{ $soc['href'] }}" class="bijp-footer-soc-dark" title="{{ $soc['title'] }}" target="_blank" rel="noopener">
                                        @if($soc['type'] === 'wa')
                                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                                        @else
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="bijp-footer-bottom-dark">
                <div>
                    {{ $footerCopyright }}
                    <span style="margin-left:6px;">
                        | <a href="https://hvm-digital.id/layanan/jasa-website/jasa-pembuatan-website-surabaya" target="_blank" rel="noopener">HVM Digital</a>
                    </span>
                </div>
                <div class="bijp-footer-legal-dark">
                    @foreach($bottomLinks as $bl)
                        <a href="{{ $bl['url'] }}">{{ $bl['label'] }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</footer>
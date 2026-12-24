@php
    $keunggulanCards = [
        [
            'title' => 'Rekam Jejak Sejak 2007',
            'desc'  => 'Berawal dari UD. Borneo Putra dan resmi berbadan hukum PT pada 2019 - terus bertumbuh sebagai mitra industri yang andal.',
            'icon'  => 'arrow',
            'is_highlight' => false,
        ],
        [
            'title' => 'Legalitas Lengkap & Resmi',
            'desc'  => 'Terdaftar resmi dengan Akta Notaris No. 03 (2019), SK Kemenkumham AHU-0045445, NIB 9120206942602, dan NPWP perusahaan.',
            'icon'  => 'person',
            'is_highlight' => false,
        ],
        [
            'title' => 'Kontrak, Custom & Fabrikasi',
            'desc'  => 'Melayani produksi kontrak (Seal Spacer, Long Screw), pesanan custom, serta jasa potong, plong, tekuk, dan swaging pipa.',
            'icon'  => 'gear',
            'is_highlight' => false,
        ],
        [
            'title' => 'Harga Terbaik, Mutu Terjaga',
            'desc'  => 'Komitmen memberikan hasil presisi dengan harga langsung produsen, melayani grosir & satuan ke seluruh Indonesia.',
            'icon'  => 'check',
            'is_highlight' => true,
        ],
    ];
@endphp

<section class="bijp-keunggulan-section" id="keunggulan">
    <style>
        .bijp-keunggulan-section {
            background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
            padding: 5.5rem 0 5rem;
            border-top: 1px solid #E2E8F0;
            font-family: 'Montserrat', sans-serif;
            position: relative;
            overflow: hidden;
        }
        .bijp-keunggulan-inner {
            max-width: 1220px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        .bijp-k-header {
            display: grid;
            grid-template-columns: 180px 1fr 290px;
            gap: 2rem;
            align-items: start;
            margin-bottom: 3rem;
        }
        .bijp-k-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #0F172A;
            padding-top: 0.35rem;
        }
        .bijp-k-kicker-dot {
            width: 10px;
            height: 10px;
            border-radius: 2px;
            background: linear-gradient(135deg, #3B82F6, #1D4ED8);
            display: inline-block;
            flex-shrink: 0;
        }
        .bijp-k-title {
            font-size: clamp(1.6rem, 2.9vw, 2.35rem);
            font-weight: 500;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: #0F172A;
            margin: 0;
        }
        .bijp-k-sub {
            font-size: 0.82rem;
            line-height: 1.58;
            color: #64748B;
            margin: 0;
            padding-top: 0.25rem;
        }
        .bijp-k-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.25rem;
            align-items: start;
        }
        .bijp-k-card {
            background: linear-gradient(180deg, #FFFFFF 0%, #F1F5F9 100%);
            border: 1px solid #E2E8F0;
            border-radius: 6px;
            padding: 1.85rem 1.45rem 1.75rem;
            min-height: 365px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        }
        .bijp-k-card:nth-child(1),
        .bijp-k-card:nth-child(3) {
            margin-top: 2.75rem;
        }
        .bijp-k-card:hover {
            transform: translateY(-5px);
            border-color: #3B82F6;
            box-shadow: 0 22px 46px rgba(37, 99, 235, 0.14);
        }
        .bijp-k-card.is-highlight {
            background: linear-gradient(145deg, #DBEAFE 0%, #3B82F6 36%, #1D4ED8 70%, #0B2466 100%);
            border-color: rgba(59, 130, 246, 0.65);
            box-shadow: 0 20px 44px rgba(29, 78, 216, 0.28);
        }
        .bijp-k-card.is-highlight:hover {
            box-shadow: 0 26px 52px rgba(29, 78, 216, 0.38);
        }
        .bijp-k-icon-box {
            height: 155px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        .bijp-k-icon-box svg {
            width: 128px;
            height: 128px;
            display: block;
            filter: drop-shadow(0 14px 24px rgba(15, 23, 42, 0.18));
            transition: transform 0.3s ease;
        }
        .bijp-k-card:hover .bijp-k-icon-box svg {
            transform: scale(1.06) translateY(-3px);
        }
        .bijp-k-card-title {
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.32;
            color: #0F172A;
            margin: 0 0 0.55rem;
        }
        .bijp-k-card-desc {
            font-size: 0.79rem;
            line-height: 1.55;
            color: #475569;
            margin: 0;
        }
        .bijp-k-card.is-highlight .bijp-k-card-title {
            color: #FFFFFF;
        }
        .bijp-k-card.is-highlight .bijp-k-card-desc {
            color: rgba(255, 255, 255, 0.9);
        }

        @media (max-width: 1024px) {
            .bijp-k-header {
                grid-template-columns: 1fr;
                gap: 0.85rem;
                margin-bottom: 2.25rem;
            }
            .bijp-k-sub {
                max-width: 100%;
            }
            .bijp-k-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .bijp-k-card:nth-child(1),
            .bijp-k-card:nth-child(3) {
                margin-top: 0;
            }
            .bijp-k-card {
                min-height: 320px;
            }
        }
        @media (max-width: 640px) {
            .bijp-keunggulan-section {
                padding: 3.75rem 0 3.5rem;
            }
            .bijp-k-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            .bijp-k-card {
                min-height: auto;
                padding: 1.5rem 1.25rem;
            }
            .bijp-k-icon-box {
                height: 115px;
                margin-bottom: 1rem;
            }
            .bijp-k-icon-box svg {
                width: 98px;
                height: 98px;
            }
        }
    </style>

    <div class="bijp-keunggulan-inner">
        <div class="bijp-k-header" data-aos="fade-up">
            <div class="bijp-k-kicker">
                <span class="bijp-k-kicker-dot" aria-hidden="true"></span>
                <span>KEUNGGULAN</span>
            </div>
            <h2 class="bijp-k-title">
                Keunggulan Manufaktur &amp;<br>
                Komitmen Mutu Kami
            </h2>
            <p class="bijp-k-sub">
                Didukung pengalaman sejak 2007, legalitas resmi, dan kapasitas produksi fleksibel untuk kontrak maupun custom.
            </p>
        </div>

        <div class="bijp-k-grid" data-aos="fade-up" data-aos-delay="80">
            @foreach($keunggulanCards as $card)
                <article class="bijp-k-card {{ $card['is_highlight'] ? 'is-highlight' : '' }}">
                    <div class="bijp-k-icon-box" aria-hidden="true">
                        @if($card['icon'] === 'arrow')
                            <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="kArrowGrad" x1="15" y1="105" x2="105" y2="15" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#0F172A"/>
                                        <stop offset="52%" stop-color="#1D4ED8"/>
                                        <stop offset="100%" stop-color="#93C5FD"/>
                                    </linearGradient>
                                </defs>
                                <path d="M28 24H96V92H74V61.5L35.5 100L20 84.5L58.5 46H28V24Z" fill="url(#kArrowGrad)" stroke="rgba(255,255,255,0.45)" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        @elseif($card['icon'] === 'person')
                            <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <radialGradient id="kHeadGrad" cx="38%" cy="32%" r="65%">
                                        <stop offset="0%" stop-color="#DBEAFE"/>
                                        <stop offset="45%" stop-color="#2563EB"/>
                                        <stop offset="100%" stop-color="#0F172A"/>
                                    </radialGradient>
                                    <linearGradient id="kBodyGrad" x1="20" y1="65" x2="100" y2="110" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#60A5FA"/>
                                        <stop offset="45%" stop-color="#1E3A8A"/>
                                        <stop offset="100%" stop-color="#0F172A"/>
                                    </linearGradient>
                                </defs>
                                <circle cx="60" cy="36" r="21" fill="url(#kHeadGrad)"/>
                                <path d="M20 96C20 75 38 64 60 64C82 64 100 75 100 96C100 100 96 104 91 104H29C24 104 20 100 20 96Z" fill="url(#kBodyGrad)" stroke="rgba(255,255,255,0.4)" stroke-width="2"/>
                                <path d="M55 66L60 88L65 66" stroke="#DBEAFE" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        @elseif($card['icon'] === 'gear')
                            <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="kGearGrad" x1="15" y1="15" x2="105" y2="105" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#93C5FD"/>
                                        <stop offset="48%" stop-color="#1E40AF"/>
                                        <stop offset="100%" stop-color="#0F172A"/>
                                    </linearGradient>
                                </defs>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M52 14H68L71 27C74.5 28 77.8 29.4 80.8 31.3L92 24.5L103.5 36L96.7 47.2C98.6 50.2 100 53.5 101 57L114 60V76L101 79C100 82.5 98.6 85.8 96.7 88.8L103.5 100L92 111.5L80.8 104.7C77.8 106.6 74.5 108 71 109L68 122H52L49 109C45.5 108 42.2 106.6 39.2 104.7L28 111.5L16.5 100L23.3 88.8C21.4 85.8 20 82.5 19 79L6 76V60L19 57C20 53.5 21.4 50.2 23.3 47.2L16.5 36L28 24.5L39.2 31.3C42.2 29.4 45.5 28 49 27L52 14ZM60 85C69.4 85 77 77.4 77 68C77 58.6 69.4 51 60 51C50.6 51 43 58.6 43 68C43 77.4 50.6 85 60 85Z" transform="translate(0 -8)" fill="url(#kGearGrad)" stroke="rgba(255,255,255,0.45)" stroke-width="2" stroke-linejoin="round"/>
                            </svg>
                        @else
                            <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="kCheckGrad" x1="20" y1="20" x2="100" y2="100" gradientUnits="userSpaceOnUse">
                                        <stop offset="0%" stop-color="#0F172A"/>
                                        <stop offset="55%" stop-color="#1E3A8A"/>
                                        <stop offset="100%" stop-color="#93C5FD"/>
                                    </linearGradient>
                                </defs>
                                <path d="M22 62L47 87L98 31" stroke="url(#kCheckGrad)" stroke-width="20" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M22 62L47 87L98 31" stroke="rgba(255,255,255,0.5)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        @endif
                    </div>

                    <div>
                        <h3 class="bijp-k-card-title">{{ $card['title'] }}</h3>
                        <p class="bijp-k-card-desc">{{ $card['desc'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

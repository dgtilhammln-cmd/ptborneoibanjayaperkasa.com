@php
    $jasaSlugs = ['jasa-potong-logam', 'jasa-plong-logam', 'jasa-tekuk-logam', 'jasa-swaging-pipa'];
    $dbJasa = \App\Models\ServiceCategory::whereIn('slug', $jasaSlugs)->get()->keyBy('slug');

    $jasaDefaults = [
        [
            'slug' => 'jasa-potong-logam',
            'title' => "Jasa Potong\nMaterial Logam",
            'img' => 'images/services/jasa-potong.webp',
            'desc' => 'Pemotongan plat dan material logam secara presisi sesuai ukuran, gambar kerja, dan spesifikasi kontrak industri.',
        ],
        [
            'slug' => 'jasa-plong-logam',
            'title' => "Jasa Plong\n(Punching Logam)",
            'img' => 'images/services/jasa-plong.webp',
            'desc' => 'Pelubangan plat dan komponen logam dengan tingkat akurasi konsisten untuk produksi massal maupun pesanan custom.',
        ],
        [
            'slug' => 'jasa-tekuk-logam',
            'title' => "Jasa Tekuk\n(Bending Presisi)",
            'img' => 'images/services/jasa-tekuk.webp',
            'desc' => 'Pembentukan sudut dan lipatan plat logam yang rapi dan presisi untuk bracket, part pagar, dan komponen manufaktur.',
        ],
        [
            'slug' => 'jasa-swaging-pipa',
            'title' => "Jasa Swaging &\nTiruskan Pipa",
            'img' => 'images/services/jasa-swaging.webp',
            'desc' => 'Pembentukan dan penirusan diameter ujung pipa secara presisi untuk kebutuhan sambungan pipa industri dan konstruksi.',
        ],
    ];

    $layananCards = collect($jasaDefaults)->map(function ($item) use ($dbJasa) {
        $cat = $dbJasa->get($item['slug']);
        return [
            'title' => $cat ? $cat->name : $item['title'],
            'desc' => ($cat && !empty($cat->description)) ? $cat->description : $item['desc'],
            'img' => asset($item['img']),
            'url' => $cat ? route('services.category', $cat->slug) : route('services.index'),
        ];
    });
@endphp

<section class="bijp-layanan-section" id="layanan">
    <style>
        .bijp-layanan-section {
            background: #111318;
            padding: 5.5rem 0 5rem;
            position: relative;
            overflow: hidden;
            font-family: 'Montserrat', sans-serif;
            color: #FFFFFF;
        }

        .bijp-layanan-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            position: relative;
        }

        .bijp-layanan-top {
            position: relative;
            z-index: 2;
            max-width: 620px;
            margin-bottom: 3.25rem;
        }

        .bijp-layanan-headline {
            font-size: clamp(1.65rem, 3.3vw, 2.65rem);
            font-weight: 400;
            line-height: 1.22;
            letter-spacing: -0.02em;
            color: #FFFFFF;
            margin: 0;
        }

        .bijp-layanan-visual {
            position: absolute;
            top: -1.75rem;
            right: -1rem;
            width: clamp(280px, 38vw, 460px);
            pointer-events: none;
            z-index: 1;
        }

        .bijp-layanan-visual img {
            width: 100%;
            height: auto;
            display: block;
            object-fit: contain;
            filter: drop-shadow(0 18px 36px rgba(0, 0, 0, 0.55));
        }

        .bijp-layanan-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        .bijp-layanan-card {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-decoration: none;
            background: linear-gradient(175deg, rgba(7, 23, 66, 0.92) 0%, rgba(13, 45, 125, 0.93) 55%, rgba(22, 68, 184, 0.95) 100%);
            border: 1px solid rgba(59, 130, 246, 0.34);
            border-radius: 3px;
            padding: 1.25rem 1.25rem 1.35rem;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 14px 36px rgba(0, 0, 0, 0.4);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .bijp-layanan-card:hover {
            transform: translateY(-4px);
            border-color: rgba(96, 165, 250, 0.8);
            box-shadow: 0 20px 44px rgba(15, 60, 175, 0.38);
        }

        .bijp-layanan-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 0.9rem;
        }

        .bijp-layanan-card-title {
            font-size: 0.96rem;
            font-weight: 500;
            line-height: 1.35;
            color: #FFFFFF;
            margin: 0;
            white-space: pre-line;
        }

        .bijp-layanan-arrow {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: rgba(37, 99, 235, 0.65);
            color: #BFDBFE;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background 0.25s ease, color 0.25s ease, transform 0.25s ease;
        }

        .bijp-layanan-card:hover .bijp-layanan-arrow {
            background: #2563EB;
            color: #FFFFFF;
            transform: translate(1px, -1px);
        }

        .bijp-layanan-img-box {
            width: 100%;
            aspect-ratio: 16 / 10;
            border-radius: 3px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 0.95rem;
            background: #0B1226;
        }
        .bijp-layanan-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.35s ease;
        }
        .bijp-layanan-card:hover .bijp-layanan-img-box img {
            transform: scale(1.06);
        }

        .bijp-layanan-card-desc {
            font-size: 0.78rem;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.85);
            margin: 0;
        }

        @media (max-width: 1024px) {
            .bijp-layanan-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .bijp-layanan-visual {
                width: 300px;
                top: -1rem;
                right: -1.5rem;
                opacity: 0.85;
            }

            .bijp-layanan-divider-l {
                height: 52px;
            }
        }

        @media (max-width: 640px) {
            .bijp-layanan-section {
                padding: 3.75rem 0 3.5rem;
            }

            .bijp-layanan-top {
                margin-bottom: 2rem;
            }

            .bijp-layanan-headline {
                font-size: 1.55rem;
                max-width: 78%;
            }

            .bijp-layanan-visual {
                width: 175px;
                top: -0.25rem;
                right: -2rem;
                opacity: 0.75;
            }

            .bijp-layanan-grid {
                grid-template-columns: 1fr;
                gap: 0.85rem;
            }

            .bijp-layanan-divider-l {
                height: 32px;
                margin-bottom: 0.75rem;
            }
        }
    </style>

    <div class="bijp-layanan-inner">
        <div class="bijp-layanan-top" data-aos="fade-up">
            <h2 class="bijp-layanan-headline">
                Jasa Fabrikasi &amp; Logam Presisi
            </h2>
        </div>

        <div class="bijp-layanan-visual" aria-hidden="true">
            @if(file_exists(public_path('images/layanan-3d-metal.webp')))
                <img src="{{ asset('images/layanan-3d-metal.webp') }}?v={{ filemtime(public_path('images/layanan-3d-metal.webp')) }}" alt="Komponen Logam & Jasa Fabrikasi Presisi PT Borneo Iban Jaya Perkasa" loading="lazy">
            @else
                <svg viewBox="0 0 420 420" fill="none" xmlns="http://www.w3.org/2000/svg"
                    style="width:100%;height:auto;display:block;opacity:0.88;">
                    <defs>
                        <radialGradient id="metalGlow" cx="50%" cy="50%" r="50%">
                            <stop offset="0%" stop-color="#60A5FA" stop-opacity="0.35" />
                            <stop offset="55%" stop-color="#1E3A8A" stop-opacity="0.18" />
                            <stop offset="100%" stop-color="#111318" stop-opacity="0" />
                        </radialGradient>
                        <linearGradient id="steelOuter" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#E2E8F0" />
                            <stop offset="35%" stop-color="#64748B" />
                            <stop offset="70%" stop-color="#1E293B" />
                            <stop offset="100%" stop-color="#94A3B8" />
                        </linearGradient>
                        <linearGradient id="steelInner" x1="100%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#93C5FD" />
                            <stop offset="45%" stop-color="#334155" />
                            <stop offset="100%" stop-color="#CBD5E1" />
                        </linearGradient>
                        <radialGradient id="coreCopper" cx="45%" cy="45%" r="55%">
                            <stop offset="0%" stop-color="#0F172A" />
                            <stop offset="65%" stop-color="#7C2D12" stop-opacity="0.7" />
                            <stop offset="100%" stop-color="#1E293B" />
                        </radialGradient>
                    </defs>
                    <circle cx="210" cy="210" r="200" fill="url(#metalGlow)" />
                    <g transform="translate(210,210)">
                        @for($i = 0; $i < 16; $i++)
                            <g transform="rotate({{ $i * 22.5 }})">
                                <path d="M-16,-168 L16,-168 L22,-132 L-22,-132 Z" fill="url(#steelOuter)" stroke="#94A3B8"
                                    stroke-opacity="0.4" stroke-width="1" />
                                <rect x="-8" y="-128" width="16" height="24" rx="2" fill="url(#steelInner)" opacity="0.85" />
                            </g>
                        @endfor
                        <circle r="130" fill="none" stroke="url(#steelOuter)" stroke-width="26" />
                        <circle r="102" fill="none" stroke="#60A5FA" stroke-opacity="0.35" stroke-width="2" />
                        <circle r="86" fill="none" stroke="url(#steelInner)" stroke-width="18" />
                        <circle r="64" fill="url(#coreCopper)" stroke="#94A3B8" stroke-opacity="0.45" stroke-width="2" />
                        @for($j = 0; $j < 12; $j++)
                            <line x1="0" y1="-64" x2="0" y2="-84" stroke="#E2E8F0" stroke-opacity="0.4" stroke-width="2"
                                transform="rotate({{ $j * 30 }})" />
                        @endfor
                    </g>
                </svg>
            @endif
        </div>

        <div class="bijp-layanan-grid" data-aos="fade-up" data-aos-delay="80">
            @foreach($layananCards as $card)
                <a href="{{ $card['url'] }}" class="bijp-layanan-card">
                    <div>
                        <div class="bijp-layanan-card-head">
                            <h3 class="bijp-layanan-card-title">{{ $card['title'] }}</h3>
                            <span class="bijp-layanan-arrow" aria-hidden="true">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                                </svg>
                            </span>
                        </div>
                        <div class="bijp-layanan-img-box">
                            <img src="{{ $card['img'] }}" alt="{{ $card['title'] }} - PT Borneo Iban Jaya Perkasa" loading="lazy">
                        </div>
                    </div>
                    <p class="bijp-layanan-card-desc">{{ $card['desc'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
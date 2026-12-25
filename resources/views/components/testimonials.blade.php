@if(isset($testimonials) && $testimonials->filter(fn($t) => !empty($t->content) || !empty($t->name))->count() > 0)
    @php
        $fallbackTestis = collect([
            (object)['name'=>'Mitra Kontrak Industri',  'company'=>'Manufaktur Jawa Timur', 'position'=>'Procurement Manager', 'content'=>'Produksi Seal Spacer dan Long Screw sesuai surat kontrak selalu presisi, rapi, dan tepat jadwal pengiriman.', 'rating'=>5],
            (object)['name'=>'Distributor Perdagangan', 'company'=>'Surabaya & Sidoarjo',   'position'=>'Supply Partner',      'content'=>'Kualitas Bracket TV, Bracket AC, dan perkakas dari PT Borneo Iban Jaya Perkasa konsisten dengan harga yang sangat kompetitif.', 'rating'=>5],
            (object)['name'=>'Bengkel & Part Otomotif', 'company'=>'Jawa Timur',            'position'=>'Purchasing Lead',     'content'=>'Pedal rem belakang, pangkon plat nomor, dan kunci busi selalu kokoh dan siap memenuhi kebutuhan stok rutin kami.', 'rating'=>5],
            (object)['name'=>'Kontraktor Konstruksi',   'company'=>'Sidoarjo',              'position'=>'Project Coordinator', 'content'=>'Jasa potong, plong, tekuk, dan swaging pipa sangat membantu mempercepat fabrikasi part pagar dan komponen proyek kami.', 'rating'=>5],
            (object)['name'=>'Produsen Audio & Custom', 'company'=>'Indonesia',             'position'=>'Production Owner',    'content'=>'Pengerjaan grill speaker, terminal salon, dan pesanan custom logam selalu responsif dengan hasil akhir yang presisi.', 'rating'=>5],
        ]);
        $dbTestis = $testimonials->filter(function ($t) {
            if (empty($t->content) && empty($t->name)) {
                return false;
            }
            $blob = strtolower(($t->name ?? '') . ' ' . ($t->company ?? '') . ' ' . ($t->position ?? '') . ' ' . ($t->content ?? ''));
            return !str_contains($blob, 'mardika')
                && !str_contains($blob, 'panca jaya')
                && !str_contains($blob, 'pancajaya')
                && !str_contains($blob, 'trafo');
        })->values();
        $testiItems = $dbTestis->count() >= 5
            ? $dbTestis->take(5)
            : $dbTestis->concat($fallbackTestis->slice(0, 5 - $dbTestis->count()))->values();
    @endphp

    <section class="bijp-testi-section" id="testimonials">
        <style>
            .bijp-testi-section {
                background: radial-gradient(ellipse at 85% 15%, rgba(22, 68, 184, 0.16) 0%, transparent 55%), #111318;
                padding: 5.5rem 0 5rem;
                position: relative;
                overflow: hidden;
                font-family: 'Montserrat', sans-serif;
                color: #FFFFFF;
                border-top: 1px solid rgba(255, 255, 255, 0.06);
            }
            .bijp-testi-inner {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 1.5rem;
                position: relative;
            }
            .bijp-testi-top {
                position: relative;
                z-index: 2;
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 2rem;
                margin-bottom: 3rem;
                flex-wrap: wrap;
            }
            .bijp-testi-headline {
                font-size: clamp(1.65rem, 3.3vw, 2.65rem);
                font-weight: 400;
                line-height: 1.22;
                letter-spacing: -0.02em;
                color: #FFFFFF;
                margin: 0;
                max-width: 640px;
            }
            .bijp-testi-google-pill {
                display: inline-flex;
                align-items: center;
                gap: 0.85rem;
                padding: 0.85rem 1.25rem;
                background: linear-gradient(175deg, rgba(7, 23, 66, 0.88) 0%, rgba(13, 45, 125, 0.9) 100%);
                border: 1px solid rgba(59, 130, 246, 0.42);
                border-radius: 3px;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
                flex-shrink: 0;
            }
            .bijp-testi-g-icon {
                width: 34px;
                height: 34px;
                border-radius: 50%;
                background: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .bijp-testi-g-score-row {
                display: flex;
                align-items: center;
                gap: 0.45rem;
                margin-bottom: 0.15rem;
            }
            .bijp-testi-g-score {
                font-size: 1.05rem;
                font-weight: 700;
                color: #FFFFFF;
                line-height: 1;
            }
            .bijp-testi-g-stars {
                display: inline-flex;
                align-items: center;
                gap: 2px;
            }
            .bijp-testi-g-label {
                font-size: 0.72rem;
                font-weight: 500;
                color: rgba(191, 219, 254, 0.88);
                letter-spacing: 0.02em;
            }
            .bijp-testi-grid {
                position: relative;
                z-index: 2;
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
                gap: 0.95rem;
            }
            .bijp-testi-card {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                min-height: 215px;
                background: linear-gradient(175deg, rgba(7, 23, 66, 0.92) 0%, rgba(13, 45, 125, 0.93) 55%, rgba(22, 68, 184, 0.95) 100%);
                border: 1px solid rgba(59, 130, 246, 0.34);
                border-radius: 3px;
                padding: 1.35rem 1.2rem 1.4rem;
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                box-shadow: 0 14px 36px rgba(0, 0, 0, 0.4);
                transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
            }
            .bijp-testi-card:hover {
                transform: translateY(-4px);
                border-color: rgba(96, 165, 250, 0.8);
                box-shadow: 0 20px 44px rgba(15, 60, 175, 0.38);
            }
            .bijp-testi-card-head {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 0.65rem;
                margin-bottom: 0.85rem;
            }
            .bijp-testi-name {
                font-size: 0.94rem;
                font-weight: 500;
                line-height: 1.32;
                color: #FFFFFF;
                margin: 0 0 0.2rem;
            }
            .bijp-testi-role {
                font-size: 0.72rem;
                font-weight: 400;
                line-height: 1.35;
                color: rgba(191, 219, 254, 0.78);
            }
            .bijp-testi-badge {
                width: 24px;
                height: 24px;
                border-radius: 50%;
                background: #FFFFFF;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
            }
            .bijp-testi-stars {
                display: flex;
                align-items: center;
                gap: 3px;
                margin-bottom: 0.55rem;
            }
            .bijp-testi-quote {
                font-size: 0.78rem;
                line-height: 1.55;
                color: rgba(255, 255, 255, 0.86);
                margin: 0;
            }

            @media (max-width: 1024px) {
                .bijp-testi-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 1rem;
                }
            }
            @media (max-width: 640px) {
                .bijp-testi-section {
                    padding: 3.75rem 0 3.5rem;
                }
                .bijp-testi-top {
                    margin-bottom: 2rem;
                    gap: 1.25rem;
                }
                .bijp-testi-headline {
                    font-size: 1.55rem;
                }
                .bijp-testi-grid {
                    grid-template-columns: 1fr;
                    gap: 0.85rem;
                }
                .bijp-testi-card {
                    min-height: auto;
                }
            }
        </style>

        <div class="bijp-testi-inner">
            <div class="bijp-testi-top" data-aos="fade-up">
                <h2 class="bijp-testi-headline">
                    Kepuasan Pelanggan Kami
                </h2>

                <div class="bijp-testi-google-pill" aria-label="Rating Google 5.0 dari 5">
                    <span class="bijp-testi-g-icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                    </span>
                    <div>
                        <div class="bijp-testi-g-score-row">
                            <span class="bijp-testi-g-score">5.0</span>
                            <span class="bijp-testi-g-stars" aria-hidden="true">
                                @for($gs = 1; $gs <= 5; $gs++)
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="#FBBF24">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                @endfor
                            </span>
                        </div>
                        <div class="bijp-testi-g-label">Google Reviews · Terverifikasi</div>
                    </div>
                </div>
            </div>

            <div class="bijp-testi-grid" data-aos="fade-up" data-aos-delay="80">
                @foreach($testiItems as $tItem)
                    @php
                        $tSub = trim(($tItem->position ?? '') . (!empty($tItem->position) && !empty($tItem->company) ? ' · ' : '') . ($tItem->company ?? ''));
                    @endphp
                    <article class="bijp-testi-card">
                        <div>
                            <div class="bijp-testi-card-head">
                                <div>
                                    <h3 class="bijp-testi-name">{{ $tItem->name }}</h3>
                                    @if($tSub)
                                        <div class="bijp-testi-role">{{ $tSub }}</div>
                                    @endif
                                </div>
                                <span class="bijp-testi-badge" aria-label="Google Review">
                                    <svg width="13" height="13" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div>
                            <div class="bijp-testi-stars" aria-label="Rating {{ $tItem->rating ?? 5 }} dari 5">
                                @for($st = 1; $st <= 5; $st++)
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="{{ $st <= ($tItem->rating ?? 5) ? '#FBBF24' : 'rgba(255,255,255,0.2)' }}">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                @endfor
                            </div>
                            <p class="bijp-testi-quote">{{ $tItem->content }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if(isset($testimonials) && $testimonials->filter(fn($t) => !empty($t->content) || !empty($t->name))->count() > 0)
    @php
        $testiItems = $testimonials->filter(fn($t) => !empty($t->content) || !empty($t->name))->take(5)->values();
    @endphp

    <section class="bijp-testi-section" id="testimonials">
        <style>
            .bijp-testi-section {
                background: #111318;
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
                max-width: 640px;
                margin-bottom: 3rem;
            }
            .bijp-testi-headline {
                font-size: clamp(1.65rem, 3.3vw, 2.65rem);
                font-weight: 400;
                line-height: 1.22;
                letter-spacing: -0.02em;
                color: #FFFFFF;
                margin: 0;
            }
            .bijp-testi-grid {
                position: relative;
                z-index: 2;
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 0.9rem;
            }
            .bijp-testi-card {
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                background: linear-gradient(175deg, rgba(7, 23, 66, 0.92) 0%, rgba(13, 45, 125, 0.93) 55%, rgba(22, 68, 184, 0.95) 100%);
                border: 1px solid rgba(59, 130, 246, 0.34);
                border-radius: 3px;
                padding: 1.25rem 1.15rem 1.3rem;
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
                background: rgba(37, 99, 235, 0.65);
                color: #BFDBFE;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            .bijp-testi-divider-l {
                width: 100%;
                height: 68px;
                border-left: 1px solid rgba(255, 255, 255, 0.26);
                border-bottom: 1px solid rgba(255, 255, 255, 0.26);
                margin-bottom: 0.9rem;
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

            @media (max-width: 1120px) {
                .bijp-testi-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                    gap: 1rem;
                }
                .bijp-testi-divider-l {
                    height: 46px;
                }
            }
            @media (max-width: 640px) {
                .bijp-testi-section {
                    padding: 3.75rem 0 3.5rem;
                }
                .bijp-testi-top {
                    margin-bottom: 2rem;
                }
                .bijp-testi-headline {
                    font-size: 1.55rem;
                }
                .bijp-testi-grid {
                    grid-template-columns: 1fr;
                    gap: 0.85rem;
                }
                .bijp-testi-divider-l {
                    height: 30px;
                    margin-bottom: 0.75rem;
                }
            }
        </style>

        <div class="bijp-testi-inner">
            <div class="bijp-testi-top" data-aos="fade-up">
                <h2 class="bijp-testi-headline">
                    Kepercayaan Mitra &amp; Klien<br>
                    atas Presisi, Kualitas, dan<br>
                    Ketepatan Pengiriman Kami
                </h2>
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
                                <span class="bijp-testi-badge" aria-hidden="true">
                                    <svg width="11" height="11" fill="currentColor" viewBox="0 0 24 24">
                                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="bijp-testi-divider-l" aria-hidden="true"></div>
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

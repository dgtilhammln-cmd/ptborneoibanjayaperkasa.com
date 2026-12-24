@php
    $faqList = collect($faqs ?? [])->filter(function ($item) {
        $q = $item['question'] ?? ($item['q'] ?? '');
        $a = $item['answer'] ?? ($item['a'] ?? '');
        return !empty($q) && !empty($a);
    })->take(3)->values();
    $isEmbedded = !empty($embedded);
@endphp

@if($faqList->count() > 0)
    <section class="bijp-faq-split {{ $isEmbedded ? 'is-embedded' : '' }}" id="faq" aria-label="Pertanyaan Umum (FAQ)">
        <style>
            .bijp-faq-split {
                display: grid;
                grid-template-columns: 1fr 1fr;
                font-family: 'Montserrat', sans-serif;
                background: #111318;
                color: #FFFFFF;
                overflow: hidden;
                width: 100%;
            }
            .bijp-faq-split.is-embedded {
                grid-template-columns: 1fr;
                border-radius: 10px;
                margin-top: 2rem;
                border: 1px solid rgba(59, 130, 246, 0.25);
            }
            .bijp-faq-split.is-embedded .bijp-faq-left {
                padding: 1.5rem 1.75rem;
                align-items: flex-start;
                text-align: left;
            }
            .bijp-faq-split.is-embedded .bijp-faq-top-meta {
                margin-bottom: 0.75rem;
            }
            .bijp-faq-split.is-embedded .bijp-faq-center-wrap {
                max-width: 100%;
                align-items: flex-start;
            }
            .bijp-faq-split.is-embedded .bijp-faq-headline {
                font-size: 1.35rem;
                margin: 0 0 0.45rem;
            }
            .bijp-faq-split.is-embedded .bijp-faq-subcopy {
                max-width: 100%;
                font-size: 0.84rem;
            }
            .bijp-faq-split.is-embedded .bijp-faq-bottom-meta {
                display: none;
            }
            .bijp-faq-split.is-embedded .bijp-faq-right {
                padding: 1.25rem 1.75rem;
            }
            .bijp-faq-split.is-embedded .bijp-faq-rows {
                max-width: 100%;
            }
            .bijp-faq-split.is-embedded .bijp-faq-row {
                grid-template-columns: 22px 1fr;
                gap: 0.4rem 0.75rem;
                padding: 1.05rem 0;
            }
            .bijp-faq-split.is-embedded .bijp-faq-plus {
                grid-row: 1 / span 2;
            }
            .bijp-faq-split.is-embedded .bijp-faq-q,
            .bijp-faq-split.is-embedded .bijp-faq-a {
                grid-column: 2;
            }
            .bijp-faq-left {
                background: linear-gradient(175deg, rgba(7, 23, 66, 0.96) 0%, rgba(13, 45, 125, 0.97) 55%, rgba(22, 68, 184, 1) 100%);
                padding: 1.75rem 2.25rem 2rem;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                align-items: center;
                text-align: center;
                position: relative;
            }
            .bijp-faq-top-meta {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
                font-size: 0.72rem;
                font-weight: 500;
                letter-spacing: 0.04em;
                color: rgba(191, 219, 254, 0.72);
                margin-bottom: 1.5rem;
            }
            .bijp-faq-center-wrap {
                max-width: 420px;
                margin: auto 0;
                display: flex;
                flex-direction: column;
                align-items: center;
            }
            .bijp-faq-headline {
                font-size: clamp(1.5rem, 2.7vw, 2.15rem);
                font-weight: 500;
                line-height: 1.2;
                letter-spacing: -0.02em;
                color: #FFFFFF;
                margin: 0 0 1.5rem;
            }
            .bijp-faq-gear-wrap {
                width: clamp(110px, 14vw, 155px);
                margin: 0 auto 1.5rem;
            }
            .bijp-faq-gear-wrap img {
                width: 100%;
                height: auto;
                display: block;
                filter: drop-shadow(0 18px 34px rgba(0, 0, 0, 0.45));
            }
            .bijp-faq-subcopy {
                font-size: 0.88rem;
                line-height: 1.55;
                color: rgba(255, 255, 255, 0.9);
                max-width: 340px;
                margin: 0;
            }
            .bijp-faq-bottom-meta {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
                font-size: 0.68rem;
                font-weight: 500;
                letter-spacing: 0.04em;
                color: rgba(191, 219, 254, 0.62);
                margin-top: 1.5rem;
            }
            .bijp-faq-right {
                background: #111318;
                padding: 1.5rem 2.75rem;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }
            .bijp-faq-rows {
                width: 100%;
                max-width: 660px;
                margin: 0 auto;
            }
            .bijp-faq-row {
                display: grid;
                grid-template-columns: 28px minmax(160px, 1.05fr) minmax(180px, 1.15fr);
                gap: 1.25rem;
                align-items: start;
                padding: 1.35rem 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            }
            .bijp-faq-row:last-child {
                border-bottom: none;
            }
            .bijp-faq-plus {
                color: #60A5FA;
                font-size: 1.25rem;
                font-weight: 400;
                line-height: 1.2;
                user-select: none;
            }
            .bijp-faq-q {
                font-size: 0.92rem;
                font-weight: 500;
                line-height: 1.4;
                color: #FFFFFF;
                margin: 0;
            }
            .bijp-faq-a {
                font-size: 0.78rem;
                line-height: 1.55;
                color: rgba(255, 255, 255, 0.72);
                margin: 0;
            }
            .bijp-faq-a a {
                color: #93C5FD;
                text-decoration: underline;
            }

            @media (max-width: 960px) {
                .bijp-faq-split {
                    grid-template-columns: 1fr;
                }
                .bijp-faq-left {
                    padding: 2.25rem 1.5rem;
                }
                .bijp-faq-right {
                    padding: 1.5rem;
                }
            }
            @media (max-width: 640px) {
                .bijp-faq-left {
                    padding: 2rem 1.25rem;
                }
                .bijp-faq-top-meta,
                .bijp-faq-bottom-meta {
                    margin-bottom: 1.5rem;
                    margin-top: 1.5rem;
                }
                .bijp-faq-headline {
                    font-size: 1.55rem;
                    margin-bottom: 1.5rem;
                }
                .bijp-faq-gear-wrap {
                    width: 130px;
                    margin-bottom: 1.5rem;
                }
                .bijp-faq-right {
                    padding: 1.25rem;
                }
                .bijp-faq-row {
                    grid-template-columns: 22px 1fr;
                    gap: 0.4rem 0.75rem;
                    padding: 1.1rem 0;
                }
                .bijp-faq-q {
                    grid-column: 2;
                    font-size: 0.88rem;
                }
                .bijp-faq-a {
                    grid-column: 2;
                    font-size: 0.76rem;
                }
            }
        </style>

        <div class="bijp-faq-left" data-aos="fade-right">
            <div class="bijp-faq-top-meta">
                <span>FAQ</span>
                <span>PT Borneo Iban Jaya Perkasa</span>
            </div>

            <div class="bijp-faq-center-wrap">
                <h2 class="bijp-faq-headline" style="margin-bottom:0;">
                    Informasi &amp; Jawaban<br>
                    Seputar Produk dan<br>
                    Jasa Fabrikasi Kami
                </h2>
            </div>

            <div class="bijp-faq-bottom-meta">
                <span>Waru, Sidoarjo</span>
                <span>Melayani Seluruh Indonesia</span>
            </div>
        </div>

        <div class="bijp-faq-right" data-aos="fade-left">
            <div class="bijp-faq-rows">
                @foreach($faqList as $item)
                    @php
                        $qText = $item['question'] ?? ($item['q'] ?? '');
                        $aText = $item['answer'] ?? ($item['a'] ?? '');
                    @endphp
                    <div class="bijp-faq-row">
                        <span class="bijp-faq-plus" aria-hidden="true">+</span>
                        <h3 class="bijp-faq-q">{{ $qText }}</h3>
                        <div class="bijp-faq-a">{!! nl2br(strip_tags($aText, '<a><strong><em><br>')) !!}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

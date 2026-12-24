@php
    /*
    |─────────────────────────────────────────────────────────────────────────
    | COMPONENT: page-hero (Banner Breadcrumb / Header Halaman — Image 1 Style)
    |─────────────────────────────────────────────────────────────────────────
    */
    $_phBgUrl = !empty($bgImage) ? $bgImage : asset('images/page-hero-bg.webp');
    $_phTitle = $pageTitle ?? 'Halaman';
    $_phCrumbs = $crumbs ?? [];
@endphp

<section class="ph-hero" aria-label="Page Header">
    <div class="ph-bg-img" style="background-image:url('{{ $_phBgUrl }}');"></div>
    <div class="ph-bg-overlay"></div>

    <div class="ph-inner">
        <h1 class="ph-title">{{ $_phTitle }}</h1>
        <nav class="ph-breadcrumb" aria-label="Breadcrumb">
            @foreach($_phCrumbs as $i => $_crumb)
                @if(isset($_crumb['url']) && $_crumb['url'])
                    <a href="{{ $_crumb['url'] }}" class="ph-crumb-link">{{ $_crumb['label'] }}</a>
                @else
                    <span class="ph-crumb-current">{{ $_crumb['label'] }}</span>
                @endif
                @if(!$loop->last)
                    <span class="ph-crumb-sep" aria-hidden="true">/</span>
                @endif
            @endforeach
        </nav>
    </div>

    {{-- Animated Ruler / Gerigi Ticks Along Bottom Edge --}}
    <div class="ph-ruler-wrap" aria-hidden="true">
        <div class="ph-ruler-track"></div>
    </div>
</section>

<style>
    .ph-hero {
        position: relative;
        display: flex;
        align-items: center;
        min-height: 270px;
        padding: 112px 1.5rem 3.5rem;
        overflow: hidden;
        background: #0B0E14;
        box-sizing: border-box;
        font-family: 'Montserrat', sans-serif;
    }
    .ph-bg-img {
        position: absolute;
        inset: 0;
        background-size: cover;
        background-position: center;
        z-index: 0;
    }
    .ph-bg-overlay {
        position: absolute;
        inset: 0;
        z-index: 1;
        background: linear-gradient(90deg, rgba(10, 14, 22, 0.92) 0%, rgba(10, 14, 22, 0.72) 50%, rgba(10, 14, 22, 0.42) 100%);
    }
    .ph-inner {
        position: relative;
        z-index: 2;
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
        text-align: left;
    }
    .ph-title {
        font-family: 'Montserrat', sans-serif;
        font-size: clamp(1.75rem, 3.8vw, 2.85rem);
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.18;
        letter-spacing: 0.01em;
        margin: 0 0 0.65rem;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.35);
    }
    .ph-breadcrumb {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-wrap: wrap;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.86rem;
        font-weight: 400;
        letter-spacing: 0.01em;
    }
    .ph-crumb-link {
        color: rgba(255, 255, 255, 0.78);
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .ph-crumb-link:hover {
        color: #FFFFFF;
        text-decoration: underline;
    }
    .ph-crumb-sep {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.8rem;
        user-select: none;
    }
    .ph-crumb-current {
        color: #FFFFFF;
        font-weight: 700;
    }
    .ph-ruler-wrap {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 22px;
        z-index: 3;
        overflow: hidden;
        pointer-events: none;
    }
    .ph-ruler-track {
        width: 200%;
        height: 100%;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='22' viewBox='0 0 64 22'%3E%3Cg stroke='%23ffffff' stroke-opacity='0.65' stroke-width='1'%3E%3Cline x1='0' y1='0' x2='0' y2='22'/%3E%3Cline x1='8' y1='10' x2='8' y2='22'/%3E%3Cline x1='16' y1='10' x2='16' y2='22'/%3E%3Cline x1='24' y1='10' x2='24' y2='22'/%3E%3Cline x1='32' y1='4' x2='32' y2='22'/%3E%3Cline x1='40' y1='10' x2='40' y2='22'/%3E%3Cline x1='48' y1='10' x2='48' y2='22'/%3E%3Cline x1='56' y1='10' x2='56' y2='22'/%3E%3C/g%3E%3C/svg%3E");
        background-repeat: repeat-x;
        background-position: bottom left;
        animation: phRulerSlide 14s linear infinite;
    }
    @keyframes phRulerSlide {
        0% { transform: translateX(0); }
        100% { transform: translateX(-64px); }
    }
    @media (max-width: 768px) {
        .ph-hero {
            min-height: 200px;
            padding: 92px 1rem 2.75rem !important;
        }
        .ph-title {
            font-size: clamp(1.35rem, 5.5vw, 1.85rem);
            margin-bottom: 0.45rem;
        }
        .ph-breadcrumb {
            font-size: 0.76rem;
            gap: 0.35rem;
        }
        .ph-ruler-wrap {
            height: 18px;
        }
    }
</style>

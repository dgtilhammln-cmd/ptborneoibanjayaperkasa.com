@php
    /*
    |─────────────────────────────────────────────────────────────────────────
    | COMPONENT: page-hero (Minimalist Light Breadcrumb Bar — Uniform All Pages)
    |─────────────────────────────────────────────────────────────────────────
    */
    $_phTitle  = $pageTitle ?? 'Halaman';
    $_phCrumbs = $crumbs ?? [];
@endphp

<div class="ph-min-wrap" aria-label="Breadcrumb">
    <nav class="ph-min-bar">
        @foreach($_phCrumbs as $i => $_crumb)
            @if($i > 0)
                <span class="ph-min-sep" aria-hidden="true">/</span>
            @endif
            @if(!empty($_crumb['url']))
                <a href="{{ $_crumb['url'] }}" class="ph-min-link">{{ $_crumb['label'] }}</a>
            @else
                <span class="ph-min-curr">{{ $_crumb['label'] }}</span>
            @endif
        @endforeach
    </nav>
    <h1 class="ph-min-sr-only">{{ $_phTitle }}</h1>
</div>

<style>
    .ph-min-wrap {
        width: 100%;
        background: transparent;
        box-sizing: border-box;
    }
    .ph-min-bar {
        max-width: 1340px;
        width: 100%;
        box-sizing: border-box;
        margin: 0 auto;
        padding: 105px 1.5rem 0.5rem !important;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.45rem;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.8rem;
        color: #64748b;
    }
    .ph-min-link {
        color: #64748b;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.15s ease;
    }
    .ph-min-link:hover {
        color: #0084ff;
    }
    .ph-min-sep {
        color: #cbd5e1;
        user-select: none;
    }
    .ph-min-curr {
        color: #0f172a;
        font-weight: 600;
    }
    .ph-min-sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }
    @media (max-width: 768px) {
        .ph-min-bar {
            padding: 88px 1rem 0.35rem !important;
            font-size: 0.75rem;
            gap: 0.35rem;
        }
    }
</style>

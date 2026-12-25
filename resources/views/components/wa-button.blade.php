{{-- Floating WhatsApp Button (Pill + CS Avatar) --}}
@php
    $wa = \App\Models\WaSetting::primary();
    $rawWa = $wa ? $wa->nomor_wa : (\App\Models\Setting::get('company_whatsapp') ?? \App\Models\Setting::get('phone') ?? '6281259896884');
    $cleanWa = preg_replace('/[^0-9]/', '', $rawWa);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $isHomeWa = request()->routeIs('home');
@endphp
<style>
    .wa-float {
        position: fixed;
        bottom: 1.5rem;
        right: 1.5rem;
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 0.7rem;
        font-family: 'Montserrat', sans-serif;
        transition: opacity 0.32s ease, transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.32s ease;
    }
    .wa-float.wa-float--home-hidden {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateY(18px);
    }
    .wa-float-pill {
        background: #FFFFFF;
        color: #0F172A;
        border: 1px solid #EEF2F6;
        border-radius: 9999px;
        padding: 0.65rem 1.25rem;
        font-size: 0.84rem;
        font-weight: 600;
        font-family: 'Montserrat', sans-serif;
        white-space: nowrap;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14);
        cursor: pointer;
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, color 0.2s ease;
    }
    .wa-float:hover .wa-float-pill {
        transform: translateY(-2px);
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.18);
        color: #0084FF;
    }
    .wa-float-avatar-btn {
        position: relative;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        padding: 3px;
        background: linear-gradient(135deg, #0084FF 0%, #0066CC 100%);
        border: none;
        cursor: pointer;
        box-shadow: 0 10px 26px rgba(0, 132, 255, 0.32);
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
        flex-shrink: 0;
    }
    .wa-float:hover .wa-float-avatar-btn {
        transform: scale(1.06);
        box-shadow: 0 14px 34px rgba(0, 132, 255, 0.42);
    }
    .wa-float-avatar-inner {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        overflow: hidden;
        background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
        border: 2px solid #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
    }
    .wa-float-avatar-inner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
    }
    .wa-float-online {
        position: absolute;
        bottom: 1px;
        right: 1px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #0084FF;
        border: 2.5px solid #FFFFFF;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
    }
    @media (max-width: 639px) {
        .wa-float {
            bottom: calc(1.65rem + env(safe-area-inset-bottom, 0px));
            right: 1.15rem;
            gap: 0.6rem;
        }
        .wa-float-pill {
            padding: 0.62rem 1.15rem;
            font-size: 0.82rem;
        }
        .wa-float-avatar-btn {
            width: 56px;
            height: 56px;
        }
    }
</style>

<div id="pjeWaFloat" class="wa-float {{ $isHomeWa ? 'wa-float--home-hidden' : '' }}" aria-label="Chat WhatsApp">
    <button
        type="button"
        onclick="typeof openOrderModal === 'function' ? openOrderModal('Floating Button') : window.open('https://wa.me/{{ $cleanWa }}', '_blank')"
        class="wa-float-pill">
        Konsultasi Gratis
    </button>
    <button
        type="button"
        onclick="typeof openOrderModal === 'function' ? openOrderModal('Floating Button') : window.open('https://wa.me/{{ $cleanWa }}', '_blank')"
        class="wa-float-avatar-btn"
        aria-label="Chat via WhatsApp">
        <div class="wa-float-avatar-inner">
            <svg width="26" height="26" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </div>
        <span class="wa-float-online" aria-hidden="true"></span>
    </button>
</div>

@if($isHomeWa)
<script>
(function() {
    var waEl = document.getElementById('pjeWaFloat');
    if (!waEl) return;

    function syncHomeWaFloat() {
        var heroEl = document.querySelector('main section, .pje-hero-section, .hero-section');
        var threshold = heroEl ? Math.max(260, heroEl.offsetHeight - 140) : 420;
        var shouldShow = (window.scrollY || window.pageYOffset || 0) >= threshold;
        waEl.classList.toggle('wa-float--home-hidden', !shouldShow);
    }

    window.addEventListener('scroll', syncHomeWaFloat, { passive: true });
    document.addEventListener('DOMContentLoaded', syncHomeWaFloat);
    syncHomeWaFloat();
})();
</script>
@endif

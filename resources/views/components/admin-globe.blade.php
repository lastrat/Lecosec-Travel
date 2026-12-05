{{--
    Globe animé de la page de connexion admin : sphère en relief, méridiens qui tournent,
    avion en orbite, trajet Douala → Canada et cartes flottantes. CSS/SVG pur, sans librairie.
    Les animations s'arrêtent si le visiteur a demandé « réduire les animations ».
--}}
<div aria-hidden="true" class="lg-globe relative mx-auto aspect-square" style="width: min(540px, 100%, calc(100vh - 420px))">
    <style>
        .lg-globe .spin-meridian { transform-box: fill-box; transform-origin: center; animation: lg-meridian 9s linear infinite; }
        .lg-globe .float-a { animation: lg-float 6s ease-in-out infinite; }
        .lg-globe .float-b { animation: lg-float 7s ease-in-out -2s infinite; }
        .lg-globe .float-c { animation: lg-float 8s ease-in-out -4s infinite; }
        .lg-globe .pulse { transform-box: fill-box; transform-origin: center; animation: lg-pulse 2.4s ease-out infinite; }
        .lg-globe .dash { animation: lg-dash 3s linear infinite; }
        .lg-globe .halo { animation: lg-halo 6s ease-in-out infinite; }
        @keyframes lg-meridian { 0% { transform: scaleX(1); } 50% { transform: scaleX(0.02); } 100% { transform: scaleX(1); } }
        @keyframes lg-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-12px); } }
        @keyframes lg-pulse { 0% { transform: scale(1); opacity: .9; } 100% { transform: scale(3.2); opacity: 0; } }
        @keyframes lg-dash { to { stroke-dashoffset: -48; } }
        @keyframes lg-halo { 0%, 100% { opacity: .55; transform: scale(1); } 50% { opacity: .8; transform: scale(1.06); } }
        @media (prefers-reduced-motion: reduce) {
            .lg-globe *, .lg-globe .spin-meridian { animation: none !important; }
            .lg-globe .plane-motion { display: none; }
        }
    </style>

    {{-- Halo lumineux --}}
    <div class="halo absolute inset-[8%] rounded-full bg-accent/25 blur-3xl"></div>
    <div class="absolute inset-[18%] rounded-full bg-sky-400/20 blur-2xl"></div>

    <svg viewBox="0 0 400 400" class="relative h-full w-full" fill="none">
        <defs>
            <radialGradient id="lg-sphere" cx="35%" cy="30%" r="75%">
                <stop offset="0%" stop-color="#3b5fb0"/>
                <stop offset="45%" style="stop-color: rgb(var(--c-ink-900))"/>
                <stop offset="100%" stop-color="#040b1f"/>
            </radialGradient>
            <radialGradient id="lg-shine" cx="32%" cy="26%" r="30%">
                <stop offset="0%" stop-color="#fff" stop-opacity=".35"/>
                <stop offset="100%" stop-color="#fff" stop-opacity="0"/>
            </radialGradient>
            <clipPath id="lg-clip"><circle cx="200" cy="200" r="130"/></clipPath>
            <path id="lg-orbit" d="M 40 220 A 165 62 -18 1 1 360 180 A 165 62 -18 1 1 40 220"/>
        </defs>

        {{-- Orbite (partie arrière) --}}
        <ellipse cx="200" cy="200" rx="165" ry="62" transform="rotate(-18 200 200)" stroke="white" stroke-opacity=".12" stroke-width="1.5"/>

        {{-- Sphère --}}
        <circle cx="200" cy="200" r="130" fill="url(#lg-sphere)"/>
        <g clip-path="url(#lg-clip)" stroke="white" stroke-width="1">
            {{-- Parallèles --}}
            @foreach ([-90, -50, -10, 30, 70, 105] as $y)
                @php $rx = sqrt(max(0, 130 ** 2 - $y ** 2)); @endphp
                <ellipse cx="200" cy="{{ 200 + $y }}" rx="{{ round($rx, 1) }}" ry="{{ round($rx * 0.16, 1) }}" stroke-opacity=".14"/>
            @endforeach
            {{-- Méridiens qui tournent --}}
            @foreach ([0, -1.5, -3, -4.5, -6, -7.5] as $delay)
                <ellipse class="spin-meridian" cx="200" cy="200" rx="130" ry="130" stroke-opacity=".22" style="animation-delay: {{ $delay }}s"/>
            @endforeach
            <line x1="200" y1="70" x2="200" y2="330" stroke-opacity=".18"/>
            {{-- Trame de points (continents stylisés) --}}
            <g fill="white" stroke="none" fill-opacity=".35">
                @foreach ([[150,120],[162,128],[174,122],[140,138],[156,142],[170,140],[184,136],[150,156],[166,160],[236,150],[248,158],[260,150],[244,172],[256,176],[268,168],[232,190],[246,196],[214,214],[226,222],[238,230],[220,240],[232,250],[226,266],[160,232],[172,244],[180,258],[168,262]] as [$x, $y])
                    <circle cx="{{ $x }}" cy="{{ $y }}" r="2.2"/>
                @endforeach
            </g>
        </g>
        <circle cx="200" cy="200" r="130" fill="url(#lg-shine)"/>
        <circle cx="200" cy="200" r="130" stroke="white" stroke-opacity=".25" stroke-width="1.5"/>

        {{-- Trajet Douala → Canada --}}
        <path d="M 226 222 C 230 150, 190 110, 158 128" stroke="white" stroke-width="2" stroke-linecap="round" stroke-dasharray="3 9" class="dash"/>
        <circle cx="226" cy="222" r="5" class="fill-accent"/>
        <circle cx="226" cy="222" r="5" class="pulse fill-accent"/>
        <circle cx="158" cy="128" r="4.5" fill="white"/>
        <circle cx="158" cy="128" r="4.5" fill="white" class="pulse" style="animation-delay: 1.2s"/>

        {{-- Orbite (partie avant) + avion --}}
        <path d="M 40 220 A 165 62 -18 0 0 360 180" stroke="white" stroke-opacity=".35" stroke-width="1.5" stroke-dasharray="1 7" stroke-linecap="round"/>
        <g class="plane-motion">
            <g>
                <circle r="16" fill="white"/>
                <g transform="rotate(45) translate(-9 -9) scale(.75)" style="stroke: rgb(var(--c-ink-900))" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>
                </g>
                <animateMotion dur="14s" repeatCount="indefinite" rotate="auto"><mpath href="#lg-orbit"/></animateMotion>
            </g>
        </g>
    </svg>

    {{-- Cartes flottantes --}}
    <div class="float-a absolute [@media(max-height:760px)]:hidden -left-2 top-[5%] flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white shadow-soft-lg backdrop-blur-md">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-accent"><x-icon name="inbox" size="17" /></span>
        <span><span class="block text-sm font-semibold">Demandes</span><span class="block text-xs text-white/60">Visas, voyages, rendez-vous</span></span>
    </div>
    <div class="float-b absolute [@media(max-height:760px)]:hidden -right-4 top-[60%] flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white shadow-soft-lg backdrop-blur-md">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-ink-900"><x-icon name="bar-chart" size="17" /></span>
        <span><span class="block text-sm font-semibold">Statistiques</span><span class="block text-xs text-white/60">Qualité et provenance</span></span>
    </div>
    <div class="float-c absolute [@media(max-height:760px)]:hidden bottom-0 left-0 flex items-center gap-3 rounded-2xl border border-white/15 bg-white/10 px-4 py-3 text-white shadow-soft-lg backdrop-blur-md">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15"><x-icon name="globe" size="17" /></span>
        <span><span class="block text-sm font-semibold">Douala → Canada & monde</span><span class="block text-xs text-white/60">Offres, contenus, équipe</span></span>
    </div>
</div>

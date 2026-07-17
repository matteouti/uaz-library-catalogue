@extends('layouts.app')

@section('title',  __('text.graduating_class_title'))


@section('content')

    <div class="max-w-6xl mx-auto px-4 py-3">



    <!-- 🎬 HERO PREMIUM -->
    <div class="relative h-[480px] md:h-[590px] rounded-3xl overflow-hidden mb-20 shadow-2xl">

        <!-- 🎞 SLIDER -->
        <div class="absolute inset-0 flex w-[1000%] h-full animate-slide scale-105">

            @for($i=1; $i<=5; $i++)
                <img src="/images/promos/promo{{ $i }}.jpg"
                    class="w-[10%] h-full object-cover brightness-75 contrast-110">
            @endfor

            @for($i=1; $i<=5; $i++)
                <img src="/images/promos/promo{{ $i }}.jpg"
                    class="w-[10%] h-full object-cover brightness-75 contrast-110">
            @endfor

        </div>

        <!-- 🌑 DARK OVERLAY -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>

        <!-- ✨ LIGHT GLOW -->
        <div class="absolute top-[-80px] left-1/2 -translate-x-1/2 w-[500px] h-[500px] bg-blue-500/20 blur-3xl rounded-full"></div>



        <!-- 🧊 CONTENT -->
        <div class="relative z-10 h-full flex items-end">

            <div class="w-full p-5 md:p-8">

                <div class="max-w-6xl space-y-2.5">

                    <!-- BADGE -->
                    <div
                        class="animate-fade-up animation-delay-200

                            inline-flex items-center

                            px-3 py-1

                            rounded-full

                            bg-white/10
                            backdrop-blur-md

                            border border-white/20

                            text-[10px] md:text-[11px]
                            tracking-[0.25em]
                            uppercase
                            text-white">

                        {{ __('text.sigle_auz') }}

                    </div>

                    <!-- TITLE -->
                    <h1
                        class="animate-fade-up animation-delay-500

                            text-2xl md:text-5xl
                            font-black
                            leading-[1.05]
                            tracking-tight
                            text-white">

                        🎓 {{ __('text.graduating_classes') }}

                    </h1>

                    <!-- DESCRIPTION -->
                    <p
                        class="animate-fade-up animation-delay-700

                            max-w-2xl

                            text-sm md:text-base
                            leading-relaxed
                            text-gray-200">

                        <span class="uppercase tracking-[0.2em] text-white/70 text-[10px] md:text-xs font-semibold">
                            {{ __('text.excellence_years') }}
                        </span>

                        <span class="mx-2 text-white/40">•</span>

                        {{ __('text.mission_desc') }}

                    </p>

                    <!-- STATS + text_theses -->
                    <div
                        class="animate-fade-up animation-delay-1000
                            flex flex-wrap lg:flex-nowrap items-center gap-4 pt-3">

                        <!-- STAT -->
                        <div
                            class="group flex items-center gap-3
                                px-4 py-3 rounded-2xl
                                bg-white/10 backdrop-blur-xl
                                border border-white/15
                                shadow-xl
                                hover:bg-white/15 hover:scale-[1.02]
                                transition duration-300">

                            <div
                                class="text-3xl md:text-4xl
                                    font-black
                                    leading-none
                                    text-white">

                                3K+

                            </div>

                            <div
                                class="text-[10px] md:text-[11px]
                                    uppercase
                                    tracking-[0.18em]
                                    text-gray-300
                                    leading-tight">

                                {{ __('text.students') }}<br>
                                {{ __('text.graduates') }}

                            </div>

                        </div>

                        <!-- text_theses -->
                        <!-- text_theses
                        <div
                            class="group
                                flex-1
                                max-w-4xl

                                flex items-center gap-3

                                px-5 py-2

                                rounded-2xl

                                bg-gradient-to-r from-blue-500/20 to-indigo-500/20
                                backdrop-blur-xl
                                border border-blue-300/30

                                shadow-lg

                                hover:from-blue-500/30
                                hover:to-indigo-500/30

                                transition-all duration-300">

                            <span class="text-lg shrink-0">
                                📚
                            </span>

                            <span
                                class="text-sm md:text-base
                                    font-semibold
                                    text-white
                                    leading-snug">

                                {{ __('text.text_theses') }}



                            </span>

                        </div>
                        -->

                    </div>

                </div>

            </div>

        </div>


    </div>

    <!-- 🌍 WORLD ALUMNI MAP -->
    <div class="relative mb-24">


        <!-- BG GLOW -->
        <div class="absolute inset-0 flex justify-center -z-10">
            <div class="w-[500px] h-[500px] bg-blue-500/10 blur-3xl rounded-full"></div>
        </div>

        <div
            class="relative overflow-hidden

                rounded-[32px]

                border border-white/10

                bg-gradient-to-br
                from-slate-950
                via-slate-900
                to-black

                shadow-[0_20px_80px_rgba(0,0,0,0.45)]">


            <!-- HEADER -->
            <div class="relative z-10 p-6 md:p-8 border-b border-white/10">

                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5">

                    <div class="max-w-2xl">

                        <div
                            class="inline-flex items-center gap-2

                                px-4 py-1.5 mb-4

                                rounded-full

                                bg-blue-500/10

                                border border-blue-400/20

                                text-[11px]
                                tracking-[0.25em]
                                uppercase
                                text-blue-300">

                            🌍
                             {{ __('text.global_network') }}


                        </div>

                        <h2
                            class="text-2xl md:text-4xl
                                font-black
                                text-white
                                leading-tight">

                            {{ __('text.graduates') }}
                            {{ __('text.around_the_world') }}


                        </h2>

                        <p
                            class="mt-3

                                text-sm md:text-base
                                leading-relaxed
                                text-slate-300">
                            {{ __('text.global_network_desc') }}


                        </p>

                    </div>

                    <!-- STATS -->
                    <div class="flex flex-wrap gap-3">

                        <div
                            class="px-5 py-3 rounded-2xl

                                bg-white/5
                                backdrop-blur-xl

                                border border-white/10">

                            <div class="text-3xl font-black text-white">
                                3K+
                            </div>

                            <div class="text-xs uppercase tracking-[0.18em] text-slate-400">
                                Alumni
                            </div>

                        </div>

                        <div
                            class="px-5 py-3 rounded-2xl

                                bg-white/5
                                backdrop-blur-xl

                                border border-white/10">

                            <div class="text-3xl font-black text-blue-400">
                                8
                            </div>

                            <div class="text-xs uppercase tracking-[0.18em] text-slate-400">
                                Pays
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- MAP -->
            <div class="relative p-3 md:p-6">

                <div class="relative">

                    <!-- GLOW -->
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">

                        <div
                            class="w-[700px] h-[700px]

                                bg-blue-500/10

                                blur-3xl

                                rounded-full">
                        </div>

                    </div>

                    <!-- MAP -->
                    <div
                        id="worldMap"

                        class="relative z-10

                            w-full  h-[550px] lg:h-[820px]

                            rounded-[32px]

                            overflow-hidden

                            border border-white/10

                            bg-gradient-to-br
                            from-[#020617]
                            via-[#071226]
                            to-[#020617]

                            shadow-[0_20px_100px_rgba(37,99,235,0.15)]">

                             <!-- ✨ STARS INSIDE MAP -->
                            <div class="map-stars"></div>
                    </div>

                </div>

            </div>

            <!-- 🌍 COUNTRY RECAP -->
            <div class="relative z-10
                        grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-8
                        gap-4 mt-8 p-6">

                @php
                    $countries = [
                        ['name'=>'Madagascar','count'=>2600,'flag'=>'mg'],
                        ['name'=>'France','count'=>10,'flag'=>'fr'],
                        ['name'=>'USA','count'=>6,'flag'=>'us'],
                        ['name'=>'Canada','count'=>7,'flag'=>'ca'],
                        ['name'=>'Japon','count'=>3,'flag'=>'jp'],
                        ['name'=>'Allemagne','count'=>15,'flag'=>'de'],
                        ['name'=>'Thaïlande','count'=>2,'flag'=>'th'],
                        ['name'=>'Philippines','count'=>4,'flag'=>'ph'],
                    ];
                @endphp

                @foreach($countries as $country)

                    <div
                        class="group relative overflow-hidden

                            rounded-3xl

                            bg-white/[0.04]

                            backdrop-blur-2xl

                            border border-white/10

                            p-4

                            hover:bg-white/[0.07]
                            hover:-translate-y-1

                            transition duration-500">

                        <!-- LIGHT -->
                        <div
                            class="absolute top-0 right-0

                                w-20 h-20

                                bg-blue-400/10

                                blur-2xl

                                rounded-full">
                        </div>

                        <div class="relative z-10">

                            <div class="mb-3">

                                <img
                                    src="https://flagcdn.com/w80/{{ $country['flag'] }}.png"

                                    alt="{{ $country['name'] }}"

                                    class="w-12 h-12 object-cover rounded-full
                                        border border-white/10
                                        shadow-lg">

                            </div>

                            <div
                                class="text-3xl font-black text-white alumni-counter"
                                data-target="{{ $country['count'] }}">

                                 0

                            </div>

                            <div
                                class="mt-1

                                    text-xs uppercase tracking-[0.18em]

                                    text-slate-400">

                                {{ $country['name'] }}

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>


    <!-- =======================================
        PROMOTIONS - Listes et titres de mémoires
    ======================================= -->
    <div class="py-1.">
        <div class="max-w-4xl mx-auto text-center px-6">



            <h2 class="mt-4 text-3xl md:text-4xl font-extrabold text-slate-800 tracking-tight">
                Promotions.
            </h2>

            <p class="mt-3 text-lg text-slate-600">
                 {{ __('text.text_title') }}
            </p>

            <div class="mt-6 flex justify-center">
                <div class="w-24 h-1 rounded-full bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500"></div>
            </div>

        </div>
    </div>


    <!-- TIMELINE -->
    <div class="relative max-w-5xl mx-auto">

        <!-- LINE -->
        <div
            class="hidden lg:block absolute left-1/2 top-0 w-[3px] h-full
                bg-gradient-to-b from-blue-400 via-indigo-400 to-purple-500
                -translate-x-1/2 rounded-full opacity-70">
        </div>

        <div class="space-y-10">

            @foreach($promotions as $index => $promo)

                @php
                    $palette = [
                        [
                            'bg'=>'bg-blue-500',
                            'light'=>'from-blue-50 to-blue-500',
                            'border'=>'border-blue-200',
                            'text'=>'group-hover:text-blue-600',
                            'badge'=>'bg-blue-100 text-blue-700'
                        ],
                        [
                            'bg'=>'bg-indigo-500',
                            'light'=>'from-indigo-50 to-indigo-500',
                            'border'=>'border-indigo-200',
                            'text'=>'group-hover:text-indigo-600',
                            'badge'=>'bg-indigo-100 text-indigo-700'
                        ],
                        [
                            'bg'=>'bg-purple-500',
                            'light'=>'from-purple-50 to-purple-500',
                            'border'=>'border-purple-200',
                            'text'=>'group-hover:text-purple-600',
                            'badge'=>'bg-purple-100 text-purple-700'
                        ],
                        [
                            'bg'=>'bg-pink-500',
                            'light'=>'from-pink-50 to-pink-500',
                            'border'=>'border-pink-200',
                            'text'=>'group-hover:text-pink-600',
                            'badge'=>'bg-pink-100 text-pink-700'
                        ],
                        [
                            'bg'=>'bg-orange-500',
                            'light'=>'from-orange-50 to-orange-500',
                            'border'=>'border-orange-200',
                            'text'=>'group-hover:text-orange-600',
                            'badge'=>'bg-orange-100 text-orange-700'
                        ],
                    ];

                    $color = $palette[$index % count($palette)];

                    $departments = $promo['departments'] ?? [];

                    $totalGraduates = collect($departments)
                        ->sum(fn($d) => count($d['graduates'] ?? []));
                @endphp

                <div
                    class="timeline-item opacity-0 translate-y-8
                        transition-all duration-700
                        relative flex items-start"
                    style="transition-delay: {{ $index * 60 }}ms">

                    <!-- LEFT -->
                    @if($index % 2 == 0)

                        <div class="w-full lg:w-1/2 lg:pr-6 flex justify-end">

                            @include('partials.promo-card')

                        </div>

                    @else

                        <div class="hidden lg:block lg:w-1/2"></div>

                    @endif

                    <!-- CENTER DOT -->
                    <div class="hidden lg:flex relative z-20 items-start justify-center pt-8">

                        <div
                            class="w-5 h-5 {{ $color['bg'] }}
                                rounded-full border-[3px] border-white
                                shadow-lg ring-2 ring-white/50">
                        </div>

                    </div>

                    <!-- RIGHT -->
                    @if($index % 2 != 0)

                        <div class="w-full lg:w-1/2 lg:pl-6 flex justify-start">

                            @include('partials.promo-card')

                        </div>

                    @else

                        <div class="hidden lg:block lg:w-1/2"></div>

                    @endif

                </div>

            @endforeach

        </div>

    </div>


</div>

<!-- ANIMATION -->
<style>
/* Fix jsVectorMap + Tailwind v4 */
#worldMap svg {
    width: auto !important;
    height: auto !important;
    max-width: none !important;
    max-height: none !important;
}

#worldMap .jvm-container {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 100%;
}
img,
svg,
video {
    max-width: 100%;
    height: auto;
}
@keyframes slideBg {
    0% { transform: translateX(0%); }
    100% { transform: translateX(-50%); }
}

.animate-slide {
    animation: slideBg 60s linear infinite;
}
.animate-slide:hover {
    animation-play-state: paused;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(35px);
        filter: blur(10px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
        filter: blur(0);
    }
}

.animate-fade-up {
    opacity: 0;
    animation: fadeUp 1s ease forwards;
}

.animation-delay-200 {
    animation-delay: 0.2s;
}

.animation-delay-500 {
    animation-delay: 0.5s;
}

.animation-delay-700 {
    animation-delay: 0.7s;
}

.animation-delay-1000 {
    animation-delay: 1s;
}

.animation-delay-1200 {
    animation-delay: 1.2s;
}

.jvectormap-container {
    border-radius: 24px;
}

.jvectormap-tip {
    background: rgba(15,23,42,0.96) !important;
    backdrop-filter: blur(20px);

    border: 1px solid rgba(255,255,255,0.08);

    color: white !important;

    border-radius: 18px;

    box-shadow:
        0 20px 40px rgba(0,0,0,0.45);

    padding: 0 !important;
}
#worldMap {

    position: relative;

    overflow: hidden;
}

#worldMap::before {

    content: "";

    position: absolute;

    inset: 0;

    background:

        radial-gradient(circle at top,
            rgba(59,130,246,0.12),
            transparent 45%);

    pointer-events: none;

    z-index: 1;
}

.jvectormap-container {

    border-radius: 32px;
}


/* TOOLTIP */

.jvectormap-tip {

    background: rgba(2,6,23,0.96) !important;

    backdrop-filter: blur(25px);

    border-radius: 22px;

    border: 1px solid rgba(255,255,255,0.08);

    box-shadow:
        0 20px 60px rgba(0,0,0,0.5);

    padding: 0 !important;

    color: white !important;
}

/* ZOOM BUTTONS */

.jvm-zoom-btn {

    background: rgba(15,23,42,0.9) !important;

    border: 1px solid rgba(255,255,255,0.08) !important;

    backdrop-filter: blur(20px);

    color: white !important;

    border-radius: 16px !important;

    width: 36px !important;

    height: 36px !important;

    transition: 0.3s;
}

.jvm-zoom-btn:hover {

    background: #2563eb !important;
}

/* MARKER PULSE */

@keyframes pulseMarker {

    0% {
        box-shadow: 0 0 0 0 rgba(59,130,246,0.7);
    }

    70% {
        box-shadow: 0 0 0 14px rgba(59,130,246,0);
    }

    100% {
        box-shadow: 0 0 0 0 rgba(59,130,246,0);
    }
}

.animate-path{
    animation:pathMove 6s linear infinite;
}

@keyframes pathMove{
    from{
        stroke-dashoffset:100;
    }
    to{
        stroke-dashoffset:0;
    }
}
.jvm-marker{
    animation:pulseMarker 2.5s infinite;
}


.map-stars{

    position:absolute;

    inset:0;

    background-image:
        radial-gradient(rgba(255,255,255,.95) 1px, transparent 1px);

    background-size:38px 38px;

    opacity:.14;

    pointer-events:none;

    animation: starsMove 120s linear infinite;

    z-index:0;
}
@keyframes starsMove{

    from{
        transform:translateY(0);
    }

    to{
        transform:translateY(-200px);
    }
}
#worldMap{
    position:relative;

    overflow:hidden;

}

.jvm-marker{
    animation:pulseMarker 2.8s infinite;
    filter: drop-shadow(0 0 10px rgba(59,130,246,.8));
}
.jvm-container{
    position:relative;
    z-index:2;
}
.jvm-container svg{
    overflow: visible;
}
.jvm-tooltip{
    z-index:999999 !important;
}

#worldMap::after{

    content:"";

    position:absolute;

    inset:0;

    background:
        linear-gradient(
            120deg,
            transparent 20%,
            rgba(255,255,255,.03) 50%,
            transparent 80%
        );

    animation: shineMove 8s linear infinite;

    pointer-events:none;
}

@keyframes shineMove{

    from{
        transform:translateX(-100%);
    }

    to{
        transform:translateX(100%);
    }
}


.connection-line{

    opacity:.85;

    animation: lineFlow 5s linear infinite;

}

@keyframes lineFlow{

    from{
        stroke-dashoffset:120;
    }

    to{
        stroke-dashoffset:0;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {

    /* =========================
       TIMELINE ANIMATION
    ========================== */

    const items = document.querySelectorAll('.timeline-item');

    const observer = new IntersectionObserver((entries) => {

        entries.forEach(entry => {

            if (entry.isIntersecting) {

                entry.target.classList.remove(
                    'opacity-0',
                    'translate-y-8'
                );

                entry.target.classList.add(
                    'opacity-100',
                    'translate-y-0'
                );
            }

        });

    }, {
        threshold: 0.15
    });

    items.forEach(item => observer.observe(item));



    /* =========================
       ALUMNI MARKERS
    ========================== */

    const alumniMarkers = [

        {
            name: "Madagascar",
            coords: [-18.8792, 47.5079],
            alumni: 367,
            color: "#3b82f6"
        },

        {
            name: "France",
            coords: [48.8566, 2.3522],
            alumni: 10,
            color: "#8b5cf6"
        },

        {
            name: "Canada",
            coords: [45.5017, -73.5673],
            alumni: 7,
            color: "#06b6d4"
        },

        {
            name: "États-Unis",
            coords: [40.7128, -74.0060],
            alumni: 6,
            color: "#ec4899"
        },

        {
            name: "Allemagne",
            coords: [52.5200, 13.4050],
            alumni: 15,
            color: "#f59e0b"
        },

        {
            name: "Japon",
            coords: [35.6762, 139.6503],
            alumni: 3,
            color: "#10b981"
        },

        {
            name: "Thaïlande",
            coords: [13.7563, 100.5018],
            alumni: 2,
            color: "#14b8a6"
        },

        {
            name: "Philippines",
            coords: [14.5995, 120.9842],
            alumni: 4,
            color: "#f43f5e"
        },
    ];



    /* =========================
       WORLD MAP
    ========================== */

    const map = new jsVectorMap({

        selector: "#worldMap",

        map: "world",

        backgroundColor: "transparent",

        zoomButtons: false,

        zoomOnScroll: false,

        draggable: true,

        markersSelectable: true,

        selectedMarkers: [],

        focusOn: {
            x: 0.5,
            y: 0.5,
            scale: 1.55
        },



        /* =========================
           REGIONS STYLE
        ========================== */

        regionStyle: {

            initial: {

                fill: "#071226",

                stroke: "#1e293b",

                strokeWidth: 1,

                fillOpacity: 1
            },

            hover: {

                fill: "#2563eb",

                fillOpacity: 1,

                cursor: "pointer"
            }
        },



        /* =========================
           MARKERS
        ========================== */

        markers: alumniMarkers.map(marker => ({

            name: marker.name,

            coords: marker.coords,

            style: {

                initial: {

                    fill: marker.color,

                    stroke: "#ffffff",

                    strokeWidth: 4,

                    r: 9
                },

                hover: {

                    fill: "#ffffff",

                    stroke: marker.color,

                    strokeWidth: 5,

                    r: 12
                }
            }

        })),



        /* =========================
           TOOLTIP
        ========================== */

        onMarkerTooltipShow(event, tooltip, index) {

            const marker = alumniMarkers[index];

            tooltip.innerHTML = `

                <div style="
                    min-width:220px;
                    padding:18px;
                ">

                    <div style="
                        display:flex;
                        align-items:center;
                        gap:10px;
                        margin-bottom:14px;
                    ">

                        <div style="
                            width:14px;
                            height:14px;
                            border-radius:999px;
                            background:${marker.color};
                            box-shadow:0 0 20px ${marker.color};
                        "></div>

                        <div style="
                            font-size:11px;
                            letter-spacing:.22em;
                            text-transform:uppercase;
                            color:#94a3b8;
                        ">
                            Global Alumni
                        </div>

                    </div>

                    <div style="
                        font-size:24px;
                        font-weight:900;
                        color:white;
                        line-height:1.1;
                        margin-bottom:8px;
                    ">
                        ${marker.name}
                    </div>

                    <div style="
                        display:flex;
                        align-items:center;
                        justify-content:space-between;
                        gap:12px;
                    ">

                        <div style="
                            color:#cbd5e1;
                            font-size:14px;
                        ">
                            Diplômés
                        </div>

                        <div style="
                            font-size:22px;
                            font-weight:900;
                            color:${marker.color};
                        ">
                            ${marker.alumni}
                        </div>

                    </div>

                </div>

            `;
        }
    });

    window.addEventListener('resize', () => {
        drawConnections();
    });
    /* =========================
    CONNECTION LINES
    ========================== */

    const connections = [
        {
            from: [-18.8792, 47.5079], // Madagascar
            to: [48.8566, 2.3522],     // France
            color: "#8b5cf6"
        },

        {
            from: [-18.8792, 47.5079],
            to: [45.5017, -73.5673],   // Canada
            color: "#06b6d4"
        },

        {
            from: [-18.8792, 47.5079],
            to: [40.7128, -74.0060],   // USA
            color: "#ec4899"
        },

        {
            from: [-18.8792, 47.5079],
            to: [52.5200, 13.4050],    // Allemagne
            color: "#f59e0b"
        },

        {
            from: [-18.8792, 47.5079],
            to: [35.6762, 139.6503],   // Japon
            color: "#10b981"
        },

        {
            from: [-18.8792, 47.5079],
            to: [13.7563, 100.5018], // Thaïlande
            color: "#14b8a6"
        },

        {
            from: [-18.8792, 47.5079],
            to: [14.5995, 120.9842], // Philippines
            color: "#f43f5e"
        },
    ];

    function drawConnections() {

        const svg = document.querySelector('#worldMap svg');

        if (!svg) return;

        // supprimer anciennes lignes
        svg.querySelectorAll('.connection-line').forEach(el => el.remove());

        // récupérer tous les markers SVG
        const markers = document.querySelectorAll(
            '#worldMap .jvm-marker'
        );

        if (!markers.length) return;

        connections.forEach((connection, index) => {

            // Madagascar = marker 0
            const fromMarker = markers[0];

            // destination = marker suivant
            const toMarker = markers[index + 1];

            if (!fromMarker || !toMarker) return;

            // positions SVG
            const fromX = parseFloat(fromMarker.getAttribute('cx'));
            const fromY = parseFloat(fromMarker.getAttribute('cy'));

            const toX = parseFloat(toMarker.getAttribute('cx'));
            const toY = parseFloat(toMarker.getAttribute('cy'));

            // courbe
            const curveX = (fromX + toX) / 2;

            const curveY = Math.min(fromY, toY) - 120;

            const d = `
                M ${fromX} ${fromY}
                Q ${curveX} ${curveY}
                ${toX} ${toY}
            `;

            const path = document.createElementNS(
                "http://www.w3.org/2000/svg",
                "path"
            );

            path.setAttribute("d", d);

            path.setAttribute("fill", "none");

            path.setAttribute("stroke", connection.color);

            path.setAttribute("stroke-width", "2.5");

            path.setAttribute("stroke-linecap", "round");

            path.setAttribute("stroke-dasharray", "8 10");

            path.setAttribute("class", "connection-line");

            path.style.filter =
                `drop-shadow(0 0 12px ${connection.color})`;

            svg.appendChild(path);

            // ✈️ AVION
            const plane = document.createElementNS(
                "http://www.w3.org/2000/svg",
                "text"
            );

            //plane.innerHTML = "✈";
            plane.innerHTML = "🛩";
            //plane.innerHTML = "🛫";

            plane.setAttribute("font-size", "18");

            plane.setAttribute("fill", connection.color);

            plane.style.filter =
                `drop-shadow(0 0 10px ${connection.color})`;

            svg.appendChild(plane);

            // animation avion
            const pathLength = path.getTotalLength();

            function animatePlane() {

                let progress = 0;

                function move() {

                    progress += 2;

                    if (progress > pathLength) {
                        progress = 0;
                    }

                    const point = path.getPointAtLength(progress);
                    const nextPoint = path.getPointAtLength(
                        progress + 1
                    );

                    const angle = Math.atan2(
                        nextPoint.y - point.y,
                        nextPoint.x - point.x
                    ) * 180 / Math.PI;

                    plane.setAttribute(
                        "transform",
                        `
                        translate(${point.x}, ${point.y})
                        rotate(${angle})
                        `
                    );

                    requestAnimationFrame(move);
                }

                move();
            }

            animatePlane();

        });

    }

    setTimeout(() => {

        drawConnections();

    }, 500);

    window.addEventListener('resize', drawConnections);



    /* =========================
       COUNTER ANIMATION
    ========================== */

    const counters = document.querySelectorAll('.alumni-counter');

    counters.forEach(counter => {

        const target = +counter.dataset.target;

        let current = 0;

        const increment = target / 80;

        const updateCounter = () => {

            current += increment;

            if (current < target) {

                counter.innerText = Math.ceil(current);

                requestAnimationFrame(updateCounter);

            } else {

                counter.innerText = target;
            }
        };

        updateCounter();

    });



    /* =========================
       PARALLAX EFFECT
    ========================== */

    /*const worldMap = document.getElementById('worldMap');

    worldMap.addEventListener('mousemove', (e) => {

        const rect = worldMap.getBoundingClientRect();

        const x = e.clientX - rect.left;

        const y = e.clientY - rect.top;

        const moveX = (x / rect.width - 0.5) * 10;

        const moveY = (y / rect.height - 0.5) * 10;

        worldMap.style.transform = `
            perspective(1000px)
            rotateY(${moveX}deg)
            rotateX(${-moveY}deg)
        `;
    });

    worldMap.addEventListener('mouseleave', () => {

        worldMap.style.transform = `
            perspective(1000px)
            rotateY(0deg)
            rotateX(0deg)
        `;
    });*/

});
</script>

@endsection

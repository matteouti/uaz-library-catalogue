@extends('layouts.app')

@section('title', __('text.home_title'))

@section('content')



<!-- HERO SLIDER -->
<section class="relative w-full h-screen overflow-hidden bg-gray-950 text-white">

    <!-- BACKGROUND -->
    <img src="{{ asset('images/slide1.jpeg') }}"
         class="absolute inset-0 w-full h-full object-cover opacity-30">

    <!-- GLOW -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-blue-500/20 blur-3xl rounded-full"></div>

    <!-- CONTENT -->
    <div class="relative z-10 h-full flex flex-col justify-start pt-5">

        <div class="w-full px-6 md:px-12">

            <!-- 🔍 SEARCH EN HAUT -->
            <div class="mb-8 flex justify-center">

                <form action="/books" method="GET" class="w-full max-w-2xl">

                    <div class="flex items-center bg-white/10 backdrop-blur-xl rounded-2xl border border-white/10 overflow-hidden
                                hover:border-blue-400/50 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/30
                                transition-all duration-300">

                        <input type="text"
                            name="search"
                            placeholder="🔍 {{ __('text.search_book') }}"
                            class="w-full px-5 py-4 bg-transparent outline-none text-white placeholder-gray-400">

                        <button type="submit"
                            class="px-7 py-4 font-semibold text-white
                                bg-gradient-to-r from-blue-600 to-indigo-600
                                hover:from-blue-700 hover:to-indigo-700 transition">

                            {{ __('text.search') }}
                        </button>

                    </div>

                </form>

            </div>

            <!-- GRID -->
            <!-- GRID -->
            <div class="grid md:grid-cols-5 gap-8 items-center">

                <!-- LEFT -->
                <div class="md:col-span-2">

                    <h1 class="text-4xl md:text-5xl font-extrabold leading-tight mb-4 animate-slide-up">
                        {{ __('text.library') }} <br>

                        <span class="inline-block bg-gradient-to-r from-blue-400 to-indigo-500 bg-clip-text text-transparent animate-gradient">
                            {{ __('text.auz') }}
                        </span>
                    </h1>

                    <p class="text-gray-400 text-base mb-5 max-w-lg animate-fade-delay">
                        {{ __('messages.test_openning') }}
                    </p>

                    <!-- STATS -->
                    <div class="grid grid-cols-2 gap-3">

                        <div class="bg-white/5 rounded-lg p-2 text-center">
                            <p class="text-lg font-bold text-blue-400 counter"
                            data-target="{{ $stats['exemplaires'] ?? 0 }}">0</p>
                            <p class="text-xs text-gray-400">Exemplaires</p>
                        </div>

                        <div class="bg-white/5 rounded-lg p-2 text-center">
                            <p class="text-lg font-bold text-indigo-400 counter"
                            data-target="{{ $stats['notices'] ?? 0 }}">0</p>
                            <p class="text-xs text-gray-400">Notices</p>
                        </div>

                        <div class="bg-white/5 rounded-lg p-2 text-center">
                            <p class="text-lg font-bold text-purple-400 counter"
                            data-target="{{ $stats['emprunteurs'] ?? 0 }}">0</p>
                            <p class="text-xs text-gray-400">Emprunteurs</p>
                        </div>

                        <div class="bg-white/5 rounded-lg p-2 text-center">
                            <p class="text-lg font-bold text-pink-400 counter"
                            data-target="{{ $stats['authors'] ?? 0 }}">0</p>
                            <p class="text-xs text-gray-400">Auteurs</p>
                        </div>

                    </div>

                </div>

                <!-- RIGHT SLIDER -->
                <div class="hidden md:block md:col-span-3">

                    <div class="relative h-[380px] md:h-[440px] rounded-2xl overflow-hidden shadow-2xl">

                        <!-- SLIDES -->
                        <div id="slider" class="w-full h-full relative">

                            <!-- SLIDE 1 -->
                            <div class="slide active absolute inset-0">
                                <img src="{{ asset('images/gallery/principal.jpeg') }}"
                                    class="w-full h-full object-cover slide-img">

                                <div class="overlay"></div>

                                <div class="caption">
                                    <h3 class="title">{{ __('text.main_room') }}</h3>
                                    <p class="desc">{{ __('text.modern_reading_space') }}</p>
                                </div>
                            </div>

                            <!-- SLIDE 2 -->
                            <div class="slide absolute inset-0">
                                <img src="{{ asset('images/gallery/gallery6.jpeg') }}"
                                    class="w-full h-full object-cover slide-img">

                                <div class="overlay"></div>

                                <div class="caption">
                                    <h3 class="title">{{ __('text.quiet_space') }}</h3>
                                    <p class="desc">{{ __('text.quiet_space_desc') }}</p>
                                </div>
                            </div>

                            <!-- SLIDE 3 -->
                            <div class="slide absolute inset-0">
                                <img src="{{ asset('images/gallery/gallery3.jpeg') }}"
                                    class="w-full h-full object-cover slide-img">

                                <div class="overlay"></div>

                                <div class="caption">
                                    <h3 class="title">{{ __('text.study_zone') }}</h3>
                                    <p class="desc">{{ __('text.study_zone_desc') }}</p>
                                </div>
                            </div>

                            <!-- SLIDE 4 -->
                            <div class="slide absolute inset-0">
                                <img src="{{ asset('images/gallery/gallery5.jpeg') }}"
                                    class="w-full h-full object-cover slide-img">

                                <div class="overlay"></div>

                                <div class="caption">
                                    <h3 class="title">{{ __('text.rich_collection') }}</h3>
                                    <p class="desc">{{ __('text.rich_collection_desc') }}</p>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- CALL TO ACTION -->
<div class="relative overflow-hidden py-24 text-center text-white">

    <!-- BACKGROUND -->
    <!--  <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-black to-gray-800"></div>
     <div class="absolute inset-0 bg-[url('/images/slide2.jpeg')] opacity-10 bg-cover bg-center"></div>-->
 <div class="absolute inset-0 bg-gradient-to-br from-gray-900 via-black to-gray-800"></div>


    <!-- NOISE / TEXTURE -->
    <div class="absolute inset-0 opacity-10 bg-[url('/images/slide2.jpeg')]"></div>

    <!-- GLOW -->
    <div class="absolute -top-20 -left-20 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>

    <!-- BORDER LIGHT -->
    <div class="absolute inset-0 border-t border-white/10"></div>

    <!-- CONTENT -->
    <div class="relative z-10 max-w-3xl mx-auto px-6 reveal">

        <h2 class="text-3xl md:text-5xl font-extrabold mb-6 leading-tight">
            {{ __('text.cta_title') }}
        </h2>

        <p class="text-gray-400 mb-10 text-lg">
            {{ __('text.cta_desc') }}
        </p>

            <a href="/books/by-sections"
                class="inline-flex items-center gap-3
                    px-8 py-4 rounded-2xl font-semibold text-white

                    bg-white/10 backdrop-blur-xl
                    border border-white/20

                    hover:bg-white/20 hover:border-white/30
                    hover:scale-105
                    hover:shadow-blue-500/20

                    shadow-lg hover:shadow-2xl
                    transition-all duration-300 group">

                <span class="text-lg group-hover:rotate-6 transition">📚</span>

                <span class="tracking-wide">
                    {{ __('text.explore_books') }}
                </span>

                <span class="group-hover:translate-x-1 transition">
                    →
                </span>

            </a>

    </div>
</div>
<div id="toast"
     class="fixed bottom-4 right-4 bg-blue-500/70 backdrop-blur-md text-white
            px-4 py-2 rounded-lg text-sm shadow-md border border-blue-300/30
            opacity-0 translate-y-3
            transition-all duration-300 z-50 flex items-center gap-2">

    ℹ️ {{ __('text.info_search') }}

</div>
<!-- SCRIPT -->
<script>
const f = document.querySelector('form'),
      i = f.querySelector('[name="search"]'),
      t = document.getElementById('toast');

f.onsubmit = e => {

    if (!i.value.trim()) {
        e.preventDefault();

        // ❌ stop progress si lancé
        NProgress.done();

        t.classList.remove('opacity-0','translate-y-3');
        t.classList.add('opacity-100','translate-y-0');

        setTimeout(() => {
            t.classList.add('opacity-0','translate-y-3');
            t.classList.remove('opacity-100','translate-y-0');
        }, 2000);

        return;
    }

    // ✅ seulement si valide
    NProgress.start();
};

document.addEventListener("DOMContentLoaded", () => {

    const counters = document.querySelectorAll('.counter');

    // 🔥 récupérer la langue Laravel
    const locale = "{{ app()->getLocale() }}";

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {

                const counter = entry.target;

                const animate = () => {
                    const target = +counter.dataset.target;
                    const duration = 2000;
                    let startTime = null;

                    const step = (timestamp) => {
                        if (!startTime) startTime = timestamp;

                        const progress = timestamp - startTime;
                        const percent = Math.min(progress / duration, 1);

                        // easing
                        const ease = 1 - Math.pow(1 - percent, 3);

                        const value = Math.floor(ease * target);

                        // 💡 FORMAT SELON LANGUE
                        counter.innerText = new Intl.NumberFormat(locale).format(value);

                        if (progress < duration) {
                            requestAnimationFrame(step);
                        } else {
                            counter.innerText = new Intl.NumberFormat(locale).format(target);
                        }
                    };

                    requestAnimationFrame(step);
                };

                animate();
                observer.unobserve(counter);
            }
        });
    });

    counters.forEach(counter => observer.observe(counter));

});
// SCROLL REVEAL
const reveals = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-zoom');

const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('show');
            revealObserver.unobserve(entry.target);
        }
    });
}, {
    threshold: 0.15
});

reveals.forEach((el, index) => {
    el.style.transitionDelay = `${index * 100}ms`;
    revealObserver.observe(el);
});


//
let slides = document.querySelectorAll('.slide');
let index = 0;

setInterval(() => {

    // enlever active
    slides[index].classList.remove('active');

    // prochain slide
    index = (index + 1) % slides.length;

    // ajouter active
    slides[index].classList.add('active');

}, 6000);
</script>

<style>
@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(40px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-slide-up {
    animation: slideUp 0.8s ease-out;
}

@keyframes fadeDelay {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-delay {
    animation: fadeDelay 1s ease-out 0.3s both;
}

.animate-fade-delay-2 {
    animation: fadeDelay 1s ease-out 0.6s both;
}

/* GRADIENT ANIMÉ FIX */
@keyframes gradientMove {
    0% { background-position: 0% }
    100% { background-position: 200% }
}

.animate-gradient {
    background-size: 200% auto;
    animation: gradientMove 5s linear infinite;
}


/* SCROLL ANIMATION BASE */
.reveal {
    opacity: 0;
    transform: translateY(40px);
    transition: all 0.8s ease;
}

.reveal.show {
    opacity: 1;
    transform: translateY(0);
}

/* variantes stylées */
.reveal-left {
    opacity: 0;
    transform: translateX(-60px);
    transition: all 0.8s ease;
}

.reveal-left.show {
    opacity: 1;
    transform: translateX(0);
}

.reveal-right {
    opacity: 0;
    transform: translateX(60px);
    transition: all 0.8s ease;
}

.reveal-right.show {
    opacity: 1;
    transform: translateX(0);
}

.reveal-zoom {
    opacity: 0;
    transform: scale(0.9);
    transition: all 0.6s ease;
}

.reveal-zoom.show {
    opacity: 1;
    transform: scale(1);
}

.slide {
    opacity: 0;
    transition: opacity 1s ease-in-out;
}

.slide.active {
    opacity: 1;
    z-index: 1;
}

/* ZOOM IMAGE */
.slide-img {
    transform: scale(1.1);
    transition: transform 6s ease;
}

.slide.active .slide-img {
    transform: scale(1);
}

/* OVERLAY */
.overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
}

/* TEXT ANIMATION */
.caption {
    position: absolute;
    bottom: 30px;
    left: 30px;
    color: white;
}

.title {
    font-size: 1.2rem;
    font-weight: bold;
    transform: translateY(20px);
    opacity: 0;
    transition: all 0.6s ease;
}

.desc {
    font-size: 0.9rem;
    color: #d1d5db;
    transform: translateY(20px);
    opacity: 0;
    transition: all 0.6s ease 0.2s;
}

.slide.active .title,
.slide.active .desc {
    transform: translateY(0);
    opacity: 1;
}
</style>

@endsection

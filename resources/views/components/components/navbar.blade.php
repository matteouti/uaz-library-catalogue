<nav id="navbar"
     class="fixed top-0 left-0 w-full z-50 bg-white/80 backdrop-blur-xl border-b border-gray-100 transition-all duration-300">

    <div class="max-w-7xl mx-auto px-6">

        <!-- LOGO <div class="flex items-center justify-between h-20"> -->

        <div class="flex items-center justify-between h-14">

            <!-- LOGO -->
            <a href="/" class="flex items-center gap-4 group">

                <img
                    src="{{ asset('images/logo_biblio.png') }}"
                    alt="Logo Bibliothèque"
                     class="w-10 h-10 object-contain transition duration-300 group-hover:scale-105"
                >

                <div class="leading-tight">

                    <h1 class="text-base font-bold tracking-tight text-gray-800 group-hover:text-blue-600 transition">
                        {{ __('text.home_title') }}
                    </h1>

                    <p class="text-xs text-gray-500 tracking-wide">
                        Paul Pichot.
                    </p>

                </div>

            </a>

            <!-- MENU -->
            <div class="hidden md:flex items-center gap-10">

                <!-- ACCUEIL -->
                <a
                    href="/"
                   class="relative px-2 py-1 text-sm font-bold text-gray-700
                    hover:text-blue-600 transition duration-300 group"
                >

                    {{ __('text.home') }}
                    <!-- TRAIT -->
                    <span class="absolute -bottom-2 left-0 h-0.5 bg-blue-600 rounded-full
                        transition-all duration-300
                        w-0 group-hover:w-full
                        {{ request()->is('/') ? 'w-full' : '' }}">
                    </span>


                </a>


                <!-- CATALOGUE DROPDOWN -->
                <div class="relative desktop-dropdown">

                    <!-- TRIGGER -->
                    <div
                        class="desktop-trigger relative flex items-center gap-2 text-sm font-bold cursor-pointer
                        {{ request()->is('books*') || request()->is('sections*')
                            ? 'text-blue-600'
                            : 'text-gray-700 hover:text-blue-600' }}">

                        {{ __('text.catalogue') }}

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 transition duration-300 group-hover:rotate-180"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>

                        <!-- TRAIT -->
                        <span class="absolute -bottom-2 left-0 h-0.5 bg-blue-600 rounded-full
                            transition-all duration-300 ease-out
                            w-0 group-hover:w-full
                            {{ request()->is('books*') || request()->is('sections*') ? 'w-full' : '' }}">
                        </span>
                    </div>

                    <!-- DROPDOWN -->
                    <div class="desktop-submenu absolute left-0 top-full mt-3 opacity-0 invisible translate-y-2
                        transition-all duration-200">

                        <div class="w-72 bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">

                            <div class="py-1">

                                <!-- Recherche -->
                                <a href="/books"
                                    class="block px-4 py-3 hover:bg-gray-50 transition border-b border-gray-100">

                                   <p class="text-sm font-bold text-gray-800 hover:text-blue-600">
                                        {{ __('text.search_books') }}
                                    </p>

                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ __('text.find_document') }}
                                    </p>

                                </a>

                                <!-- Sections -->
                                <a href="/books/by-sections"
                                     class="block px-4 py-3 hover:bg-gray-50 transition">

                                   <p class="text-sm font-bold text-gray-800 hover:text-blue-600">
                                        {{ __('text.books_by_section') }}
                                    </p>

                                    <p class="text-xs text-gray-500 mt-0.5">
                                        {{ __('text.explore_category') }}
                                    </p>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- VISITE VIRTUELLE -->
                <a
                    href="/virtual-tour"

                    class="relative px-2 py-1 text-sm font-bold text-gray-700
                        hover:text-blue-600 transition duration-300 group">

                    Explorer

                    <span
                        class="absolute -bottom-2 left-0 h-0.5 bg-blue-600 rounded-full
                            transition-all duration-300 ease-out
                            w-0 group-hover:w-full
                            {{ request()->is('virtual-tour') ? 'w-full' : '' }}">
                    </span>

                </a>

                <!-- Promotions  -->
                <a
                    href="/promotions"
                      class="relative px-2 py-1 text-sm font-bold text-gray-700
                    hover:text-blue-600 transition duration-300 group"
                 >
                    {{ __('text.graduating_classes') }}

                    <span class="absolute -bottom-2 left-0 h-0.5 bg-blue-600 rounded-full
                        transition-all duration-300 ease-out
                        w-0 group-hover:w-full
                        {{ request()->is('promotions') ? 'w-full' : '' }}">
                    </span>
                </a>





                <!-- A PROPOS DROPDOWN -->
                <div class="relative desktop-dropdown">

                    <!-- TRIGGER -->
                    <div class="desktop-trigger relative flex items-center gap-2 text-sm font-bold cursor-pointer
                        {{ request()->is('staff') || request()->is('faq') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">

                        {{ __('text.about_us') }}

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-4 h-4 transition duration-300 group-hover:rotate-180"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>

                        <!-- TRAIT -->
                        <span class="absolute -bottom-2 left-0 h-0.5 bg-blue-600 rounded-full
                            transition-all duration-300 ease-out
                            w-0 group-hover:w-full
                            {{ request()->is('books*') || request()->is('sections*') ? 'w-full' : '' }}">
                        </span>
                    </div>

                    <!-- DROPDOWN -->
                    <div class="desktop-submenu absolute left-0 top-full mt-3 opacity-0 invisible translate-y-2
                         transition-all duration-200">
                        <div class="w-64 bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">

                            <!-- Personnel -->
                            <a href="/staff"
                            class="block px-4 py-3 hover:bg-gray-50 transition border-b border-gray-100">

                                <p class="text-sm font-bold text-gray-800 hover:text-blue-600">
                                    {{ __('text.staff') }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    {{ __('text.discover_team') }}
                                </p>

                            </a>
                            <!-- Blog -->
                            <a href="/hour"
                            class="block px-4 py-3 hover:bg-gray-50 font-bold transition border-b border-gray-100">

                                <p class="text-sm font-medium text-gray-800 hover:text-blue-600">
                                     {{ __('text.hour') }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    {{ __('text.hour_desc') }}
                                </p>

                            </a>

                            <!-- FAQ -->
                            <a href="/faq"
                            class="block px-4 py-3 hover:bg-gray-50 transition">

                                <p class="text-sm font-medium text-gray-800 hover:text-blue-600">
                                    {{ __('text.faq') }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    {{ __('text.faq_desc') }}
                                </p>

                            </a>

                        </div>

                    </div>

                </div>
                <!-- DASHBOARD
                <a
                    href="/dashboard"
                    class="relative px-2 py-1 text-sm font-bold text-gray-700
hover:text-blue-600 transition duration-300 group"
                >
                    Dashboard


                    <span class="absolute -bottom-2 left-0 h-0.5 bg-blue-600 rounded-full
                        transition-all duration-300 ease-out
                        w-0 group-hover:w-full
                        {{ request()->is('dashboard') ? 'w-full' : '' }}">
                    </span>
                </a>
                -->
            </div>

            <!-- CTA
            <div class="hidden md:block">

                <a href="https://www.zurcher.edu.mg"
                    target="_blank" class="flex items-center gap-4 group">

                <img
                    src="{{ asset('images/logo_uaz.png') }}"
                    alt="Logo Bibliothèque"
                    class="w-12 h-12 object-contain transition duration-300 group-hover:scale-105"
                >

                <div class="leading-tight">

                    <h1 class="text-lg font-bold tracking-tight text-gray-800 group-hover:text-blue-600 transition">
                        {{ __('text.sigle_auz') }}
                    </h1>

                    <p class="text-xs text-gray-500 tracking-wide">
                         {{ __('text.auz') }}
                    </p>

                </div>

              </a>

            </div>
            -->
            <!-- MOBILE BUTTON -->
            <button id="menuBtn" class="md:hidden flex flex-col justify-center items-center w-10 h-10 group">

                <span class="line w-6 h-0.5 bg-gray-800 mb-1 transition-all duration-300"></span>
                <span class="line w-6 h-0.5 bg-gray-800 mb-1 transition-all duration-300"></span>
                <span class="line w-6 h-0.5 bg-gray-800 transition-all duration-300"></span>

            </button>

            <div class="hidden md:flex items-center ml-6">

                <div class="flex bg-gray-100 rounded-full p-1">

                    <!-- FR -->
                    <a href="{{ route('lang.switch', 'fr') }}"
                    class="flex items-center gap-2 px-3 py-1 text-sm font-medium rounded-full transition
                    {{ app()->getLocale() === 'fr'
                            ? 'bg-white text-blue-600 shadow-sm'
                            : 'text-gray-600 hover:text-blue-600' }}">

                        <img src="{{ asset('images/flags/fr.png') }}" class="w-4 h-4 rounded-full">
                        FR
                    </a>

                    <!-- EN -->
                    <a href="{{ route('lang.switch', 'en') }}"
                    class="flex items-center gap-2 px-3 py-1 text-sm font-medium rounded-full transition
                    {{ app()->getLocale() === 'en'
                            ? 'bg-white text-blue-600 shadow-sm'
                            : 'text-gray-600 hover:text-blue-600' }}">

                        <img src="{{ asset('images/flags/en.png') }}" class="w-4 h-4 rounded-full">
                        EN
                    </a>

                </div>

            </div>

        </div>

    </div>

</nav>
<!-- MOBILE MENU -->

<div id="mobileMenu"
     class="fixed inset-0 bg-white z-40
            overflow-y-auto
            opacity-0 pointer-events-none
            transition-all duration-500">

    <div class="pt-24 pb-10 px-8">

        <nav class="space-y-2">

            <!-- Accueil -->
            <a href="/" class="block py-4 text-xl font-semibold border-b">
                {{ __('text.home') }}
            </a>

            <!-- Catalogue -->
            <div>

                <button
                    class="mobile-dropdown w-full flex justify-between items-center py-4 text-xl font-semibold border-b">

                    <span>{{ __('text.catalogue') }}</span>

                    <svg class="arrow w-5 h-5 transition-transform duration-300"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>

                    </svg>

                </button>

                <div class="mobile-submenu max-h-0 overflow-hidden transition-all duration-300">

                    <a href="/books" class="block text-gray-600">
                        {{ __('text.search_books') }}
                    </a>

                    <a href="/books/by-sections" class="block text-gray-600">
                        {{ __('text.books_by_section') }}
                    </a>

                </div>

            </div>

            <!-- Explorer -->
            <a href="/virtual-tour" class="block py-4 text-xl font-semibold border-b">
                Explorer
            </a>

            <!-- Promotions -->
            <a href="/promotions" class="block py-4 text-xl font-semibold border-b">
                {{ __('text.graduating_classes') }}
            </a>

            <!-- A propos -->
            <div>

                <button
                    class="mobile-dropdown w-full flex justify-between items-center py-4 text-xl font-semibold border-b">

                    <span>{{ __('text.about_us') }}</span>

                    <svg class="arrow w-5 h-5 transition-transform duration-300"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19 9l-7 7-7-7"/>

                    </svg>

                </button>

                <div class="mobile-submenu max-h-0 overflow-hidden transition-all duration-300">

                    <a href="/staff" class="block text-gray-600">
                        {{ __('text.staff') }}
                    </a>

                    <a href="/hour" class="block text-gray-600">
                        {{ __('text.hour') }}
                    </a>

                    <a href="/faq" class="block text-gray-600">
                        FAQ
                    </a>

                </div>

            </div>

        </nav>

    </div>

</div>
<style>
.nav-active::after {
    content: '';
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(to right, #3b82f6, #6366f1);
    box-shadow: 0 0 10px #3b82f6;
}
/* HAMBURGER TO X */
.menu-open .line:nth-child(1) {
    transform: rotate(45deg) translate(5px, 5px);
}

.menu-open .line:nth-child(2) {
    opacity: 0;
}

.menu-open .line:nth-child(3) {
    transform: rotate(-45deg) translate(5px, -5px);
}

/* MOBILE MENU SHOW */
.menu-active {
    opacity: 1 !important;
    pointer-events: auto !important;
}
#mobileMenu {
    transform: translateY(-20px);
}

.menu-active {
    transform: translateY(0);
}
</style>

<script>

window.addEventListener('scroll', () => {

    const nav = document.getElementById('navbar');

    if (window.scrollY > 20) {

        nav.classList.add(
            'bg-white',
            'shadow-sm'
        );

    } else {

        nav.classList.remove(
            'bg-white',
            'shadow-sm'
        );

    }

});
document.addEventListener('DOMContentLoaded', () => {

    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');

    btn.addEventListener('click', () => {
        btn.classList.toggle('menu-open');
        menu.classList.toggle('menu-active');
    });

    document.querySelectorAll('.mobile-dropdown').forEach(button => {

        button.addEventListener('click', () => {

            const submenu = button.nextElementSibling;
            const arrow = button.querySelector('.arrow');

            if (submenu.style.maxHeight) {

                submenu.style.maxHeight = null;

            } else {

                submenu.style.maxHeight = submenu.scrollHeight + "px";

            }

            arrow.classList.toggle('rotate-180');

        });

    });

});
document.querySelectorAll('.desktop-dropdown').forEach(dropdown => {

    const trigger = dropdown.querySelector('.desktop-trigger');
    const submenu = dropdown.querySelector('.desktop-submenu');

    trigger.addEventListener('click', (e) => {
        e.stopPropagation();

        // Fermer tous les autres menus
        document.querySelectorAll('.desktop-submenu').forEach(menu => {
            if (menu !== submenu) {
                menu.classList.remove('opacity-100', 'visible', 'translate-y-0');
                menu.classList.add('opacity-0', 'invisible', 'translate-y-2');
            }
        });

        submenu.classList.toggle('opacity-100');
        submenu.classList.toggle('visible');
        submenu.classList.toggle('translate-y-0');

        submenu.classList.toggle('opacity-0');
        submenu.classList.toggle('invisible');
        submenu.classList.toggle('translate-y-2');
    });
});

// Fermer lorsqu'on clique ailleurs
document.addEventListener('click', () => {
    document.querySelectorAll('.desktop-submenu').forEach(menu => {
        menu.classList.remove('opacity-100', 'visible', 'translate-y-0');
        menu.classList.add('opacity-0', 'invisible', 'translate-y-2');
    });
});
</script>

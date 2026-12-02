<nav id="navbar"
     class="fixed top-0 left-0 w-full z-50 bg-white/80 backdrop-blur-xl border-b border-gray-100 transition-all duration-300">


         <!--<div class="max-w-7xl mx-auto px-6"> -->
    <div class="max-w-screen-2xl mx-auto px-6">

        <!-- LOGO <div class="flex items-center justify-between h-20"> -->

        <div class="flex items-center justify-between h-14">

            <!-- LOGO ET IDENTITÉ DE LA BIBLIOTHÈQUE -->
            <a href="/"
            class="flex items-center gap-3 group shrink-0">

                <!-- Logo -->
                <img
                    src="{{ asset('images/logo_biblio.png') }}"
                    alt="Logo Bibliothèque"
                    class="w-10 h-10 object-contain shrink-0 transition duration-300 group-hover:scale-105"
                >

                <!-- Nom et slogan -->
                <div class="flex flex-col justify-center leading-tight">

                    <!-- Nom de la bibliothèque -->
                    <h1 class="text-base sm:text-lg font-bold tracking-tight text-gray-800
                            group-hover:text-blue-600 transition">
                        <span>{{ __('text.home_title') }}</span>
                        <span class="text-blue-400">/ Paul Pichot</span>
                    </h1>

                    <!-- Slogan en dessous -->
                    <p class="text-[12px] sm:text-xs text-gray-500 mt-1 leading-snug desktop-menu hidden">
                        <span class="font-bold text-blue-600">✦
                          Au service de la connaissance et de la foi
                        </span>
                    </p>

                </div>

            </a>

            <!-- MENU -->
            <div class="desktop-menu hidden md:flex items-center gap-10">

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




                                <!-- ESPACE RÉSERVÉ AUX PROFESSEURS
                                <button
                                    type="button"
                                    data-open-teacher-modal
                                    class="w-full flex items-start gap-3 px-4 py-3 text-left
                                        hover:bg-blue-50 transition border-t border-gray-100 group"
                                >
                                    <span class="flex items-center justify-center w-9 h-9 rounded-xl
                                                bg-blue-100 text-blue-700 shrink-0
                                                group-hover:bg-blue-600 group-hover:text-white transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="1.8"
                                                d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2Zm3-11V6a3 3 0 0 1 6 0v2"/>
                                        </svg>
                                    </span>

                                    <span>
                                        <span class="block text-sm font-bold text-gray-800
                                                    group-hover:text-blue-700">
                                            Espace réservé aux professeurs
                                        </span>
                                        <span class="block text-xs text-gray-500 mt-1">
                                            Accès aux ressources pédagogiques
                                        </span>
                                    </span>
                                </button>
                                 -->


                            </div>

                        </div>

                    </div>

                </div>


                <!-- RESSOURCES NUMÉRIQUES DROPDOWN -->
                <div class="relative desktop-dropdown">

                    <div class="desktop-trigger relative flex items-center gap-2 text-sm font-bold cursor-pointer text-gray-700 hover:text-blue-600 transition">
                        <svg class="w-4 h-4 text-blue-600" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 6.5V3m0 3.5a8.5 8.5 0 1 0 0 17 8.5 8.5 0 0 0 0-17ZM8.5 12h7M12 8.5v7"/>
                        </svg>


                         {{ __('text.academic_resources') }}


                        <svg class="w-4 h-4 transition-transform duration-300"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m19 9-7 7-7-7"/>
                        </svg>
                    </div>

                    <div class="desktop-submenu absolute left-0 top-full mt-3 opacity-0 invisible translate-y-2 transition-all duration-200">
                        <div class="w-72 bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">

                            <!-- Ebook Central -->
                            <a href="https://ebookcentral.proquest.com/lib/zurcheradve/home.action"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex items-start gap-3 px-4 py-3 hover:bg-blue-50 transition border-b border-gray-100">

                                <span class="text-blue-600 text-xl">📚</span>
                                <span>
                                    <span class="block text-sm font-bold text-gray-800">
                                        Ebook Central
                                    </span>
                                    <span class="block text-xs text-gray-500 mt-1">

                                         {{ __('text.electronic_books') }}
                                    </span>
                                </span>
                            </a>

                            <!-- ProQuest -->
                            <a href="https://www.proquest.com/?accountid=221995"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex items-start gap-3 px-4 py-3 hover:bg-blue-50 transition">

                                <span class="text-blue-600 text-xl">🌐</span>
                                <span>
                                    <span class="block text-sm font-bold text-gray-800">
                                        ProQuest
                                    </span>
                                    <span class="block text-xs text-gray-500 mt-1">
                                        {{ __('text.documentary_databases') }}
                                    </span>
                                </span>
                            </a>

                        </div>
                    </div>
                </div>


                <!-- VISITE VIRTUELLE -->
                <a
                    href="/virtual-tour"

                    class="relative px-2 py-1 text-sm font-bold text-gray-700
                        hover:text-blue-600 transition duration-300 group">

                      {{ __('text.explore') }}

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

            </div>


            <!-- BOUTON MOBILE -->
            <button
                id="menuBtn"
                type="button"
                aria-controls="mobileMenu"
                aria-expanded="false"
                aria-label="Ouvrir le menu"
                class="md:hidden flex flex-col justify-center items-center w-10 h-10 group"
            >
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



            <div class="relative inline-flex group">

                <button
                    id="installPWADesktop"
                    type="button"
                    class="hidden items-center gap-2 px-5 py-2.5
                        rounded-full bg-white/50 backdrop-blur-xl
                        border border-blue-200/70
                        text-blue-700 text-sm font-semibold
                        shadow-sm
                        transition-all duration-300
                        hover:bg-blue-50/80
                        hover:border-blue-400
                        hover:shadow-lg hover:shadow-blue-500/15
                        hover:-translate-y-0.5
                        active:scale-95">

                    <svg class="w-5 h-5 transition-transform duration-300
                                group-hover:-translate-y-0.5"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.8"
                            d="M12 16V4m0 12-4-4m4 4 4-4M5 20h14"/>
                    </svg>

                    <span>Installer</span>

                    <span class="inline-flex items-center justify-center
                                    text-blue-500
                                    transition-transform duration-700
                                    group-hover:rotate-[360deg]
                                    group-hover:scale-125">

                            <svg class="w-4 h-4"
                                fill="currentColor"
                                viewBox="0 0 20 20">
                                <path d="M10 1l2.2 6.8L19 10l-6.8 2.2L10 19l-2.2-6.8L1 10l6.8-2.2L10 1z"/>
                            </svg>

                    </span>
                </button>

                <!-- Tooltip explicatif -->
                <div class="absolute top-full right-0 mt-3 z-[100]
                            w-72 p-4 rounded-2xl
                            bg-white/95 backdrop-blur-xl
                            border border-blue-100
                            shadow-xl shadow-blue-900/10
                            opacity-0 invisible translate-y-2
                            group-hover:opacity-100
                            group-hover:visible
                            group-hover:translate-y-0
                            transition-all duration-300
                            pointer-events-none">

                    <div class="flex items-start gap-3">

                        <div class="flex-shrink-0 w-10 h-10
                                    flex items-center justify-center
                                    rounded-xl bg-blue-50 text-blue-600">

                            <svg class="w-5 h-5"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M12 16V4m0 12-4-4m4 4 4-4M5 20h14"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-sm font-bold text-gray-800 mb-1">
                                Installer l'application
                            </p>

                            <p class="text-xs leading-relaxed text-gray-500">
                                Ajoutez le catalogue à votre écran d'accueil
                                pour y accéder rapidement, comme une
                                application classique.
                            </p>
                        </div>

                    </div>

                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-[11px] font-medium text-blue-600">
                            ✨ Accès rapide • Expérience améliorée
                        </p>
                    </div>

                </div>

            </div>




        </div>

    </div>

</nav>
<!-- MOBILE MENU -->


<!-- MOBILE MENU : PANNEAU DÉROULANT -->
<div id="mobileMenu"
     class="fixed top-14 left-0 right-0 z-40
            bg-gradient-to-br from-white via-slate-50 to-blue-50/90
            backdrop-blur-2xl
            border-t border-white/80 border-b border-blue-100
            rounded-b-2xl
            shadow-[0_16px_40px_-12px_rgba(15,23,42,0.20)]
            max-h-[calc(100dvh-3.5rem)] overflow-y-auto
            opacity-0 invisible pointer-events-none -translate-y-3
            transition-all duration-300 ease-out">

    <div class="px-5 pt-5 pb-6">

        <!-- IDENTITÉ DE LA BIBLIOTHÈQUE -->
        <div class="flex items-center gap-3 pb-5 mb-3 border-b border-gray-100">
        <div class="min-w-0">
            <p class="text-xs text-blue-800 font-semibold mt-2 leading-relaxed">
            <span class="text-amber-500">✦ </span>Au service de la connaissance et de la foi
            </p>
        </div>
        </div>


        <!-- NAVIGATION MOBILE -->
        <nav class="space-y-1">

            <!-- ACCUEIL -->
            <a href="/"
               class="mobile-link flex items-center gap-3 px-4 py-3 rounded-xl
                      text-sm font-semibold text-gray-700
                      hover:bg-blue-50 hover:text-blue-700 transition">

                <svg class="w-5 h-5 text-blue-600 shrink-0"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/>
                </svg>

                {{ __('text.home') }}
            </a>

            <!-- CATALOGUE -->
            <div class="mobile-section">

                <button type="button"
                        class="mobile-dropdown w-full flex items-center justify-between
                               px-4 py-3 rounded-xl text-sm font-semibold
                               text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">

                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-blue-600 shrink-0"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>
                        </svg>

                        {{ __('text.catalogue') }}
                    </span>

                    <svg class="arrow w-4 h-4 transition-transform duration-300"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="m19 9-7 7-7-7"/>
                    </svg>
                </button>

                <div class="mobile-submenu max-h-0 overflow-hidden
                            transition-all duration-300 ease-in-out">

                    <div class="ml-5 pl-4 py-1 border-l-2 border-blue-100">

                        <a href="/books"
                           class="mobile-link block px-3 py-3 rounded-lg
                                  text-sm text-gray-600 hover:bg-blue-50
                                  hover:text-blue-700 transition">
                            <span class="block font-semibold">
                                {{ __('text.search_books') }}
                            </span>
                            <span class="block text-xs text-gray-400 mt-1">
                                {{ __('text.find_document') }}
                            </span>
                        </a>

                        <a href="/books/by-sections"
                           class="mobile-link block px-3 py-3 rounded-lg
                                  text-sm text-gray-600 hover:bg-blue-50
                                  hover:text-blue-700 transition">
                            <span class="block font-semibold">
                                {{ __('text.books_by_section') }}
                            </span>
                            <span class="block text-xs text-gray-400 mt-1">
                                {{ __('text.explore_category') }}
                            </span>
                        </a>

                        <!--
                        <button
                            type="button"
                            data-open-teacher-modal
                            class="mobile-link w-full flex items-center gap-3 px-3 py-3
                                rounded-lg text-left text-sm text-gray-600
                                hover:bg-blue-50 hover:text-blue-700 transition"
                        >
                            <span class="flex items-center justify-center w-9 h-9 rounded-xl
                                        bg-blue-100 text-blue-700 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-9a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2Zm3-11V6a3 3 0 0 1 6 0v2"/>
                                </svg>
                            </span>

                            <span>
                                <span class="block font-semibold">
                                    Espace réservé aux professeurs
                                </span>
                                <span class="block text-xs text-gray-400 mt-1">
                                    Accès aux ressources pédagogiques
                                </span>
                            </span>
                        </button>
                         -->


                    </div>
                </div>
            </div>


            <!-- RESSOURCES NUMÉRIQUES - MOBILE -->
            <div class="mobile-section">

                <button type="button"
                        class="mobile-dropdown w-full flex items-center justify-between
                            px-4 py-3 rounded-xl text-sm font-semibold
                            text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">

                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-blue-600 shrink-0"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 6.5V3m0 3.5a8.5 8.5 0 1 0 0 17 8.5 8.5 0 0 0 0-17ZM8.5 12h7M12 8.5v7"/>
                        </svg>
                        {{ __('text.academic_resources') }}
                    </span>

                    <svg class="arrow w-4 h-4 transition-transform duration-300"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="m19 9-7 7-7-7"/>
                    </svg>
                </button>

                <div class="mobile-submenu max-h-0 overflow-hidden
                            transition-all duration-300 ease-in-out">

                    <div class="ml-5 pl-4 py-1 border-l-2 border-blue-100">

                        <a href="https://ebookcentral.proquest.com/lib/zurcheradve/home.action"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mobile-link block px-3 py-3 rounded-lg
                                text-sm text-gray-600 hover:bg-blue-50
                                hover:text-blue-700 transition">

                            <span class="block font-semibold">Ebook Central</span>
                            <span class="block text-xs text-gray-400 mt-1">
                                {{ __('text.electronic_books') }}
                            </span>
                        </a>

                        <a href="https://www.proquest.com/?accountid=221995"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mobile-link block px-3 py-3 rounded-lg
                                text-sm text-gray-600 hover:bg-blue-50
                                hover:text-blue-700 transition">

                            <span class="block font-semibold">ProQuest</span>
                            <span class="block text-xs text-gray-400 mt-1">
                                {{ __('text.documentary_databases') }}
                            </span>
                        </a>

                    </div>
                </div>
            </div>


            <!-- VISITE VIRTUELLE -->
            <a href="/virtual-tour"
               class="mobile-link flex items-center gap-3 px-4 py-3 rounded-xl
                      text-sm font-semibold text-gray-700
                      hover:bg-blue-50 hover:text-blue-700 transition">

                <svg class="w-5 h-5 text-blue-600 shrink-0"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M12 21s7-5.5 7-12a7 7 0 1 0-14 0c0 6.5 7 12 7 12Z"/>
                    <circle cx="12" cy="9" r="2.5"/>
                </svg>

                {{ __('text.explore') }}
            </a>

            <!-- PROMOTIONS -->
            <a href="/promotions"
               class="mobile-link flex items-center gap-3 px-4 py-3 rounded-xl
                      text-sm font-semibold text-gray-700
                      hover:bg-blue-50 hover:text-blue-700 transition">

                <svg class="w-5 h-5 text-blue-600 shrink-0"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="1.8"
                          d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.7 2.94-.09-.03a1.7 1.7 0 0 0-1.83.46l-.06.07h-3.4l-.05-.09a1.7 1.7 0 0 0-1.55-.9 1.7 1.7 0 0 0-.8.2l-.08.04-2.94-1.7.03-.09a1.7 1.7 0 0 0-.46-1.83l-.07-.06v-3.4l.09-.05a1.7 1.7 0 0 0 .7-2.35l-.04-.08 1.7-2.94.09.03a1.7 1.7 0 0 0 1.83-.46l.06-.07h3.4l.05.09a1.7 1.7 0 0 0 2.35.7l.08-.04 2.94 1.7-.03.09a1.7 1.7 0 0 0 .46 1.83l.07.06v3.4Z"/>
                </svg>

                {{ __('text.graduating_classes') }}
            </a>

            <!-- À PROPOS -->
            <div class="mobile-section">

                <button type="button"
                        class="mobile-dropdown w-full flex items-center justify-between
                               px-4 py-3 rounded-xl text-sm font-semibold
                               text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">

                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-blue-600 shrink-0"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M12 18h.01M8.5 9a3.5 3.5 0 1 1 5.8 2.6c-1.2.8-2.3 1.3-2.3 3.4M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z"/>
                        </svg>

                        {{ __('text.about_us') }}
                    </span>

                    <svg class="arrow w-4 h-4 transition-transform duration-300"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="m19 9-7 7-7-7"/>
                    </svg>
                </button>

                <div class="mobile-submenu max-h-0 overflow-hidden
                            transition-all duration-300 ease-in-out">

                    <div class="ml-5 pl-4 py-1 border-l-2 border-blue-100">

                        <a href="/staff"
                           class="mobile-link block px-3 py-3 rounded-lg
                                  text-sm font-semibold text-gray-600
                                  hover:bg-blue-50 hover:text-blue-700 transition">
                            {{ __('text.staff') }}
                            <span class="block text-xs font-normal text-gray-400 mt-1">
                                {{ __('text.discover_team') }}
                            </span>
                        </a>

                        <a href="/hour"
                           class="mobile-link block px-3 py-3 rounded-lg
                                  text-sm font-semibold text-gray-600
                                  hover:bg-blue-50 hover:text-blue-700 transition">
                            {{ __('text.hour') }}
                            <span class="block text-xs font-normal text-gray-400 mt-1">
                                {{ __('text.hour_desc') }}
                            </span>
                        </a>

                        <a href="/faq"
                           class="mobile-link block px-3 py-3 rounded-lg
                                  text-sm font-semibold text-gray-600
                                  hover:bg-blue-50 hover:text-blue-700 transition">
                            {{ __('text.faq') }}
                            <span class="block text-xs font-normal text-gray-400 mt-1">
                                {{ __('text.faq_desc') }}
                            </span>
                        </a>

                    </div>
                </div>
            </div>

        </nav>

        <!-- LANGUES -->
        <div class="mt-5 pt-4 border-t border-gray-100">

            <p class="text-xs font-bold text-blue-800 uppercase tracking-wider mb-3">
                Langue / Language
            </p>

            <div class="grid grid-cols-2 gap-3">

                <a href="{{ route('lang.switch', 'fr') }}"
                   class="flex items-center justify-center gap-2 py-3 rounded-xl
                          text-sm font-semibold transition
                          {{ app()->getLocale() === 'fr'
                              ? 'bg-blue-600 text-white shadow-md shadow-blue-100'
                              : 'bg-gray-100 text-gray-600 hover:bg-blue-50' }}">

                    <img src="{{ asset('images/flags/fr.png') }}"
                         alt="Français" class="w-5 h-5 rounded-full">
                    Français
                </a>

                <a href="{{ route('lang.switch', 'en') }}"
                   class="flex items-center justify-center gap-2 py-3 rounded-xl
                          text-sm font-semibold transition
                          {{ app()->getLocale() === 'en'
                              ? 'bg-blue-600 text-white shadow-md shadow-blue-100'
                              : 'bg-gray-100 text-gray-600 hover:bg-blue-50' }}">

                    <img src="{{ asset('images/flags/en.png') }}"
                         alt="English" class="w-5 h-5 rounded-full">
                    English
                </a>

            </div>
           <button
                id="installPWAMobile"
                type="button"
                class="hidden w-full mt-4 flex items-center justify-center gap-3
                    px-4 py-3 rounded-xl
                    bg-blue-600 text-white text-sm font-bold
                    hover:bg-blue-700 active:scale-[0.98]
                    transition shadow-md"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 16V4m0 12-4-4m4 4 4-4M5 20h14"/>
                </svg>

                📲 Installer l'application
            </button>

        </div>

        <!-- SIGNATURE -->
        <p class="text-center text-[11px] text-gray-400 mt-5">
            Bibliothèque Paul Pichot · UAZ
        </p>

    </div>
</div>



<!-- MODAL : ACCÈS PROFESSEURS -->
<div
    id="teacherAccessModal"
    class="fixed inset-0 z-[100] hidden flex
           items-center justify-center
           bg-slate-950/70 backdrop-blur-sm p-4"
    aria-hidden="true"
>
    <div
        id="teacherModalPanel"
        class="relative w-[calc(100%-2rem)] max-w-[320px]
        max-h-[calc(100dvh-32px)]
        overflow-y-auto rounded-2xl
        border border-white/80 bg-white
        shadow-[0_20px_60px_-15px_rgba(15,23,42,0.4)]
        opacity-0 translate-y-4 scale-95
        transition-all duration-300"
        role="dialog"
        aria-modal="true"
        aria-labelledby="teacherModalTitle"
        aria-describedby="teacherModalDescription"
    >
        <!-- Bande décorative supérieure -->
        <div class="h-1.5 w-full bg-gradient-to-r
                    from-blue-700 via-indigo-500 to-sky-400"></div>

        <!-- Bouton fermer -->
        <button
            type="button"
            id="closeTeacherModal"
            aria-label="Fermer la fenêtre"
            class="absolute right-4 top-4 z-10
                   flex h-9 w-9 items-center justify-center
                   rounded-full border border-gray-100
                   bg-gray-50 text-gray-500
                   transition-all duration-200
                   hover:rotate-90 hover:border-red-100
                   hover:bg-red-50 hover:text-red-600
                   focus:outline-none focus:ring-4 focus:ring-red-100"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M6 6l12 12M18 6L6 18"/>
            </svg>
        </button>

        <div class="px-4 pb-4 pt-4">


            <!-- En-tête -->
            <div class="mt-3 text-center">
                <div class="inline-flex items-center gap-2 rounded-full
                            border border-blue-100 bg-blue-50
                            px-3 py-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                    <span class="text-[10px] font-extrabold uppercase
                                 tracking-[0.18em] text-blue-700">
                        Bibliothèque UAZ
                    </span>
                </div>

                <h2
                    id="teacherModalTitle"
                    class="mt-2.5 text-lg font-extrabold
                        tracking-tight text-slate-900"
                >
                    Espace professeurs
                </h2>

                <p
                    id="teacherModalDescription"
                    class="mx-auto mt-1.5 max-w-xs text-xs leading-5 text-slate-500"
                >
                    Un espace dédié aux enseignants.
                    Saisissez votre code d’accès pour continuer.
                </p>
            </div>

            <!-- Séparateur -->
            <div class="my-4 flex items-center gap-3">
                <div class="h-px flex-1 bg-gray-100"></div>
                <span class="text-[10px] font-bold uppercase
                             tracking-[0.16em] text-gray-400">
                    Accès sécurisé
                </span>
                <div class="h-px flex-1 bg-gray-100"></div>
            </div>

            <!-- Formulaire -->
            <form id="teacherAccessForm" class="space-y-3">
                <div>
                    <label
                        for="teacherAccessCode"
                        class="mb-2 block text-sm font-bold text-slate-700"
                    >
                        Code d’accès
                    </label>

                    <div class="group relative">
                        <div class="pointer-events-none absolute inset-y-0
                                    left-0 flex items-center pl-4
                                    text-slate-400 transition-colors
                                    group-focus-within:text-blue-600">

                        </div>

                        <input
                            type="password"
                            id="teacherAccessCode"
                            name="access_code"
                            placeholder="SAISISSEZ VOTRE CODE"
                            autocomplete="off"
                            autocapitalize="characters"
                            spellcheck="false"
                            required
                            class="w-full rounded-2xl border border-slate-200
                                   bg-slate-50 py-2.5 pl-10 pr-12
                                    text-center text-base font-bold uppercase
                                   tracking-[0.16em] text-slate-800
                                   outline-none transition-all duration-200
                                   placeholder:font-medium
                                   placeholder:tracking-normal
                                   placeholder:text-slate-400
                                   focus:border-blue-500 focus:bg-white
                                   focus:ring-4 focus:ring-blue-100"
                        >

                        <!-- Afficher / masquer le code -->
                        <button
                            type="button"
                            id="toggleTeacherCode"
                            aria-label="Afficher ou masquer le code"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-0
                                   flex items-center justify-center
                                   rounded-r-2xl px-4
                                   text-slate-400 transition-colors
                                   hover:text-blue-600
                                   focus:outline-none focus:text-blue-600"
                        >
                            <svg class="h-5 w-5"
                                 fill="none" stroke="currentColor"
                                 viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    <p class="mt-2 text-xs text-slate-400">

                        La saisie est automatiquement convertie en majuscules.
                    </p>

                    <!-- Message d'erreur -->
                    <p
                        id="teacherAccessError"
                        class="hidden mt-3 rounded-xl border border-red-100
                               bg-red-50 px-4 py-3 text-sm font-medium
                               text-red-700"
                        role="alert"
                        aria-live="polite"
                    >
                        Code incorrect. Veuillez réessayer.
                    </p>
                </div>

                <!-- Bouton d'accès -->
                <button
                    type="submit"
                    class="group flex min-h-12 w-full
                           items-center justify-center gap-3
                           rounded-2xl bg-gradient-to-r
                           from-blue-700 to-indigo-600
                           px-5 py-3 text-sm font-extrabold text-white
                           shadow-lg shadow-blue-600/20
                           transition-all duration-200
                           hover:-translate-y-0.5
                           hover:from-blue-800 hover:to-indigo-700
                           hover:shadow-xl hover:shadow-blue-600/25
                           active:translate-y-0
                           focus:outline-none focus:ring-4
                           focus:ring-blue-200"
                >
                    <span>Accéder à l’espace</span>

                    <svg class="h-4 w-4 transition-transform duration-200
                                group-hover:translate-x-1"
                         fill="none" stroke="currentColor"
                         viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </button>
            </form>

            <!-- Pied du modal -->
            <div class="mt-5 border-t border-slate-100 pt-4 text-center">
                <p class="text-xs font-semibold text-slate-500">
                    Bibliothèque Paul Pichot
                </p>
                <p class="mt-1 text-[11px] text-slate-400">
                    Université Adventiste Zurcher
                </p>
            </div>
        </div>
    </div>
</div>

<script>


let deferredPrompt = null;

const installBtnDesktop = document.getElementById('installPWADesktop');
const installBtnMobile = document.getElementById('installPWAMobile');

const mobileScreen = window.matchMedia('(max-width: 767px)');

function isAppInstalled() {
    return (
        window.matchMedia('(display-mode: standalone)').matches ||
        window.navigator.standalone === true
    );
}

// Afficher le bon bouton selon la taille de l'écran
function updateInstallButtons() {
    if (isAppInstalled() || !deferredPrompt) {
        installBtnDesktop?.classList.add('hidden');
        installBtnMobile?.classList.add('hidden');
        return;
    }

    if (mobileScreen.matches) {
        // Mobile : bouton uniquement dans le menu déroulant
        installBtnDesktop?.classList.add('hidden');
        installBtnMobile?.classList.remove('hidden');
    } else {
        // Desktop : bouton dans la navbar
        installBtnMobile?.classList.add('hidden');
        installBtnDesktop?.classList.remove('hidden');
        installBtnDesktop?.classList.add('flex');
    }
}

// Événement d'installation disponible
window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();

    if (isAppInstalled()) return;

    deferredPrompt = event;

    updateInstallButtons();

    console.log('Installation PWA disponible.');
});

// Fonction commune d'installation
async function installPWA() {
    if (!deferredPrompt) return;

    const promptEvent = deferredPrompt;

    promptEvent.prompt();

    const { outcome } = await promptEvent.userChoice;

    console.log('Résultat installation :', outcome);

    if (outcome === 'accepted') {
        deferredPrompt = null;
        updateInstallButtons();
    }
}

// Événements des boutons
installBtnDesktop?.addEventListener('click', installPWA);
installBtnMobile?.addEventListener('click', installPWA);

// Changement de taille d'écran
mobileScreen.addEventListener('change', updateInstallButtons);

// Application installée
window.addEventListener('appinstalled', () => {
    deferredPrompt = null;
    updateInstallButtons();

    console.log('PWA installée avec succès.');
});

// Vérification initiale
updateInstallButtons();

</script>

<style>
/* =========================================================
   1. SOULIGNEMENT DES LIENS ACTIFS
========================================================= */
.nav-active::after {
    content: '';
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 100%;
    height: 2px;
    border-radius: 999px;
    background: linear-gradient(to right, #3b82f6, #6366f1);
    box-shadow: 0 0 10px rgba(59, 130, 246, 0.35);
}

/* =========================================================
   2. BOUTON HAMBURGER
========================================================= */
#menuBtn {
    position: relative;
    z-index: 60;
    flex-shrink: 0;
    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}

#menuBtn .line {
    display: block;
    transform-origin: center;
    transition:
        transform 300ms ease,
        opacity 200ms ease,
        background-color 200ms ease;
}

#menuBtn:hover .line {
    background-color: #2563eb;
}

#menuBtn.menu-open .line:nth-child(1) {
    transform: translateY(6px) rotate(45deg);
}

#menuBtn.menu-open .line:nth-child(2) {
    opacity: 0;
    transform: scaleX(0);
}

#menuBtn.menu-open .line:nth-child(3) {
    transform: translateY(-6px) rotate(-45deg);
}

/* =========================================================
   3. PANNEAU DU MENU MOBILE
========================================================= */
#mobileMenu {
    position: fixed;
    top: 56px;
    left: 0;
    right: 0;
    z-index: 40;

    /* Fond élégant */
    background: linear-gradient(
        145deg,
        rgba(255, 255, 255, 0.98) 0%,
        rgba(248, 250, 252, 0.98) 55%,
        rgba(239, 246, 255, 0.97) 100%
    );

    -webkit-backdrop-filter: blur(24px);
    backdrop-filter: blur(24px);

    border-top: 1px solid rgba(226, 232, 240, 0.8);
    border-bottom: 1px solid rgba(191, 219, 254, 0.8);
    border-radius: 0 0 20px 20px;

    box-shadow:
        0 18px 40px -16px rgba(15, 23, 42, 0.22),
        0 4px 12px -6px rgba(37, 99, 235, 0.08);

    max-height: calc(100vh - 56px);
    max-height: calc(100dvh - 56px);

    overflow-x: hidden;
    overflow-y: auto;
    overscroll-behavior-y: contain;
    -webkit-overflow-scrolling: touch;

    /* Typographie */
    font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
    color: #1e293b;
    -webkit-font-smoothing: antialiased;

    /* État fermé */
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateY(-12px);

    transition:
        opacity 250ms ease,
        transform 250ms ease,
        visibility 250ms ease;
}

/* État ouvert */
#mobileMenu.menu-active {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(0);
}

/* =========================================================
   4. IDENTITÉ DE LA BIBLIOTHÈQUE
========================================================= */
#mobileMenu h2 {
    color: #1e293b;
    font-size: 0.95rem;
    font-weight: 750;
    letter-spacing: -0.025em;
    line-height: 1.5;
}

#mobileMenu .text-blue-800 {
    color: #334e7d;
    font-size: 0.75rem;
    font-weight: 600;
    line-height: 1.7;
}

#mobileMenu img {
    object-fit: contain;
}

/* =========================================================
   5. LIENS PRINCIPAUX ET BOUTONS
========================================================= */
#mobileMenu .mobile-link,
#mobileMenu .mobile-dropdown {
    min-height: 48px;
    font-size: 0.875rem;
    font-weight: 600;
    letter-spacing: 0.005em;
    border-radius: 12px;

    transition:
        background-color 200ms ease,
        color 200ms ease,
        transform 200ms ease;

    -webkit-tap-highlight-color: transparent;
    touch-action: manipulation;
}

/* Survol */
#mobileMenu .mobile-link:hover,
#mobileMenu .mobile-dropdown:hover {
    background-color: rgba(219, 234, 254, 0.65);
    color: #1d4ed8;
}

/* Retour visuel au toucher */
#mobileMenu .mobile-link:active,
#mobileMenu .mobile-dropdown:active {
    background-color: rgba(219, 234, 254, 0.9);
}

/* Icônes */
#mobileMenu .mobile-link svg,
#mobileMenu .mobile-dropdown svg {
    flex-shrink: 0;
}

/* =========================================================
   6. SOUS-MENUS
========================================================= */
#mobileMenu .mobile-submenu {
    max-height: 0;
    overflow: hidden;
    transition: max-height 300ms ease-in-out;
}

#mobileMenu .mobile-submenu a {
    display: block;
    min-height: 44px;
    padding-top: 12px;
    padding-bottom: 12px;
    font-size: 0.825rem;
    line-height: 1.6;
    border-radius: 10px;
}

#mobileMenu .mobile-submenu a:hover {
    background-color: rgba(219, 234, 254, 0.6);
}

#mobileMenu .mobile-submenu .text-gray-400 {
    color: #64748b;
    font-weight: 400;
}

/* Flèches des sous-menus */
#mobileMenu .arrow {
    flex-shrink: 0;
    color: #64748b;
    transition: transform 250ms ease, color 200ms ease;
}

#mobileMenu .mobile-dropdown.submenu-open .arrow {
    color: #2563eb;
}

/* =========================================================
   7. LANGUES
========================================================= */
#mobileMenu .grid.grid-cols-2 a {
    min-height: 46px;
    border: 1px solid rgba(226, 232, 240, 0.9);
    transition:
        background-color 200ms ease,
        border-color 200ms ease,
        color 200ms ease,
        box-shadow 200ms ease;
}

#mobileMenu .grid.grid-cols-2 a:hover {
    border-color: #bfdbfe;
}

/* =========================================================
   8. BARRE DE DÉFILEMENT
========================================================= */
#mobileMenu {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
}

#mobileMenu::-webkit-scrollbar {
    width: 5px;
}

#mobileMenu::-webkit-scrollbar-track {
    background: transparent;
}

#mobileMenu::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 999px;
}

#mobileMenu::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* =========================================================
   9. BLOQUER LE DÉFILEMENT DE LA PAGE SI LE MENU EST OUVERT
========================================================= */
body.mobile-menu-open {
    overflow: hidden;
}

/* =========================================================
   10. RESPONSIVE : MOBILE ET DESKTOP
========================================================= */

/* Mobile : hamburger visible, liens desktop masqués */
@media (max-width: 767px) {
    #navbar .desktop-menu {
        display: none !important;
    }

    #navbar #menuBtn {
        display: flex !important;
    }
}

/* Desktop : liens visibles, hamburger et panneau mobile masqués */
@media (min-width: 768px) {
    #navbar .desktop-menu {
        display: flex !important;
    }

    #navbar #menuBtn {
        display: none !important;
    }

    #mobileMenu {
        display: none !important;
    }

    body.mobile-menu-open {
        overflow: auto;
    }
}

/* =========================================================
   11. ACCESSIBILITÉ : RÉDUIRE LES ANIMATIONS
========================================================= */
@media (prefers-reduced-motion: reduce) {
    #mobileMenu,
    #menuBtn .line,
    #mobileMenu .mobile-link,
    #mobileMenu .mobile-dropdown,
    #mobileMenu .mobile-submenu,
    #mobileMenu .arrow {
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
    }
}


@keyframes teacherModalShake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    50% { transform: translateX(5px); }
    75% { transform: translateX(-3px); }
}

#teacherModalPanel.animate-shake {
    animation: teacherModalShake 0.3s ease-in-out;
}

@media (prefers-reduced-motion: reduce) {
    #teacherModalPanel,
    #teacherModalPanel.animate-shake {
        animation: none !important;
        transition-duration: 0.01ms !important;
    }
}


@keyframes teacherModalShake {
    0%, 100% { transform: translateX(0); }
    20%, 60% { transform: translateX(-6px); }
    40%, 80% { transform: translateX(6px); }
}

#teacherModalPanel.animate-shake {
    animation: teacherModalShake 0.35s ease-in-out;
}

@media (prefers-reduced-motion: reduce) {
    #teacherModalPanel,
    #teacherModalPanel.animate-shake {
        animation: none !important;
        transition: none !important;
    }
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

    if (!btn || !menu) {
        console.error('Menu mobile ou bouton hamburger introuvable.');
        return;
    }

    function closeMobileMenu() {
        menu.classList.remove('menu-active');
        btn.classList.remove('menu-open');
        btn.setAttribute('aria-expanded', 'false');
        btn.setAttribute('aria-label', 'Ouvrir le menu');
        document.body.classList.remove('mobile-menu-open');
    }

    function toggleMobileMenu(event) {
        event.stopPropagation();

        const opening = !menu.classList.contains('menu-active');

        if (opening) {
            menu.classList.add('menu-active');
            btn.classList.add('menu-open');
            btn.setAttribute('aria-expanded', 'true');
            btn.setAttribute('aria-label', 'Fermer le menu');
            document.body.classList.add('mobile-menu-open');
        } else {
            closeMobileMenu();
        }
    }

    btn.addEventListener('click', toggleMobileMenu);

    // Sous-menus mobiles
    menu.querySelectorAll('.mobile-dropdown').forEach(button => {
        button.setAttribute('aria-expanded', 'false');

        button.addEventListener('click', () => {
            const submenu = button.nextElementSibling;
            const arrow = button.querySelector('.arrow');
            const opening = !button.classList.contains('submenu-open');

            menu.querySelectorAll('.mobile-dropdown').forEach(other => {
                if (other === button) return;

                other.classList.remove('submenu-open');
                other.setAttribute('aria-expanded', 'false');
                other.nextElementSibling.style.maxHeight = '0px';
                other.querySelector('.arrow')?.classList.remove('rotate-180');
            });

            button.classList.toggle('submenu-open', opening);
            button.setAttribute('aria-expanded', String(opening));

            submenu.style.maxHeight = opening
                ? submenu.scrollHeight + 'px'
                : '0px';

            arrow?.classList.toggle('rotate-180', opening);
        });
    });

    // Fermer après sélection d'un lien
    menu.querySelectorAll('a.mobile-link').forEach(link => {
        link.addEventListener('click', closeMobileMenu);
    });

    // Fermer au clic extérieur
    document.addEventListener('click', event => {
        if (
            menu.classList.contains('menu-active') &&
            !menu.contains(event.target) &&
            !btn.contains(event.target)
        ) {
            closeMobileMenu();
        }
    });

    // Fermer avec Échap
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeMobileMenu();
            btn.focus();
        }
    });

    // Fermer au passage en mode desktop
    const desktopMedia = window.matchMedia('(min-width: 768px)');

    desktopMedia.addEventListener('change', event => {
        if (event.matches) closeMobileMenu();
    });

    // État initial
    closeMobileMenu();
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


(function () {
    function initTeacherModal() {
        const modal = document.getElementById('teacherAccessModal');
        const panel = document.getElementById('teacherModalPanel');
        const form = document.getElementById('teacherAccessForm');
        const input = document.getElementById('teacherAccessCode');
        const error = document.getElementById('teacherAccessError');
        const closeButton = document.getElementById('closeTeacherModal');
        const toggleButton = document.getElementById('toggleTeacherCode');

        if (!modal || !panel || !form || !input || !error) {
            console.error(
                'Modal professeur : éléments HTML introuvables.'
            );
            return;
        }

        // Éviter d'installer plusieurs fois les événements
        if (modal.dataset.initialized === 'true') {
            return;
        }

        modal.dataset.initialized = 'true';

        let isClosing = false;

        // ==========================================
        // CONVERSION IMMÉDIATE EN MAJUSCULES
        // ==========================================
        input.style.textTransform = 'uppercase';

        input.addEventListener('input', function () {
            const start = this.selectionStart;
            const end = this.selectionEnd;
            const uppercaseValue = this.value.toUpperCase();

            if (this.value !== uppercaseValue) {
                this.value = uppercaseValue;

                // Conserver la position du curseur
                if (start !== null && end !== null) {
                    this.setSelectionRange(start, end);
                }
            }

            // Effacer le message d'erreur pendant la correction
            error.classList.add('hidden');
        });

        // ==========================================
        // OUVERTURE DU MODAL
        // ==========================================
        function openModal() {
            isClosing = false;

            // Fermer le menu mobile
            const mobileMenu = document.getElementById('mobileMenu');
            const menuBtn = document.getElementById('menuBtn');

            mobileMenu?.classList.remove('menu-active');
            menuBtn?.classList.remove('menu-open');
            menuBtn?.setAttribute('aria-expanded', 'false');

            document.body.classList.remove('mobile-menu-open');

            // Afficher le modal
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modal.setAttribute('aria-hidden', 'false');

            modal.style.display = 'flex';
            modal.style.position = 'fixed';
            modal.style.inset = '0';
            modal.style.zIndex = '99999';

            document.body.style.overflow = 'hidden';

            // Réinitialiser le formulaire
            input.value = '';
            input.type = 'password';

            error.classList.add('hidden');

            toggleButton?.setAttribute('aria-pressed', 'false');
            toggleButton?.setAttribute(
                'aria-label',
                'Afficher le code'
            );

            // Préparer l'animation
            panel.classList.remove(
                'opacity-100',
                'translate-y-0',
                'scale-100'
            );

            panel.classList.add(
                'opacity-0',
                'translate-y-4',
                'scale-95'
            );

            requestAnimationFrame(function () {
                if (isClosing) return;

                panel.classList.remove(
                    'opacity-0',
                    'translate-y-4',
                    'scale-95'
                );

                panel.classList.add(
                    'opacity-100',
                    'translate-y-0',
                    'scale-100'
                );

                input.focus();
            });
        }

        // Délégation : fonctionne pour les boutons desktop et mobile
        document.addEventListener('click', function (event) {
            const target = event.target;

            if (!(target instanceof Element)) return;

            const trigger = target.closest(
                '[data-open-teacher-modal]'
            );

            if (!trigger) return;

            event.preventDefault();
            event.stopPropagation();

            openModal();
        });

        // ==========================================
        // FERMETURE AVEC ANIMATION
        // ==========================================
        function closeModal() {
            if (
                isClosing ||
                modal.classList.contains('hidden')
            ) {
                return;
            }

            isClosing = true;

            panel.classList.remove(
                'opacity-100',
                'translate-y-0',
                'scale-100'
            );

            panel.classList.add(
                'opacity-0',
                'translate-y-4',
                'scale-95'
            );

            modal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';

            // Attendre la fin de l'animation
            window.setTimeout(function () {
                if (!isClosing) return;

                modal.classList.add('hidden');
                modal.classList.remove('flex');

                modal.style.display = '';
                modal.style.position = '';
                modal.style.inset = '';
                modal.style.zIndex = '';

                isClosing = false;
            }, 300);
        }

        closeButton?.addEventListener('click', closeModal);

        // Fermer en cliquant sur l'arrière-plan
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });

        // Fermer avec Échap
        document.addEventListener('keydown', function (event) {
            if (
                event.key === 'Escape' &&
                !modal.classList.contains('hidden')
            ) {
                closeModal();
            }
        });

        // ==========================================
        // AFFICHER / MASQUER LE CODE
        // ==========================================
        toggleButton?.addEventListener('click', function () {
            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';

            this.setAttribute(
                'aria-pressed',
                String(isPassword)
            );

            this.setAttribute(
                'aria-label',
                isPassword ? 'Masquer le code' : 'Afficher le code'
            );

            input.focus();
        });

        // ==========================================
        // VALIDATION DU CODE
        // ==========================================
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            const accessCode = input.value.trim().toUpperCase();

            if (accessCode === 'UAZ1996') {
                error.classList.add('hidden');

                // Accès à la page des livres par cours
                window.location.href = '/bookByCourse';

                return;
            }

            error.textContent =
                'Code incorrect. Veuillez vérifier votre saisie et réessayer.';

            error.classList.remove('hidden');

            // Animation légère en cas d'erreur
            panel.classList.remove('animate-shake');

            // Relancer l'animation
            void panel.offsetWidth;

            panel.classList.add('animate-shake');

            // Effacer le code et permettre une nouvelle tentative
            input.value = '';
            input.focus();
        });

        console.info(
            'Gestionnaire du modal professeur installé.'
        );
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initTeacherModal,
            { once: true }
        );
    } else {
        initTeacherModal();
    }
})();




</script>

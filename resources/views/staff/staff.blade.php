@extends('layouts.app')

@section('title',__('text.staff_title') )

@section('content')

<div class="bg-gradient-to-b from-gray-50 to-white min-h-screen pt-19 pb-24">

    <!-- HEADER -->
    <div class="max-w-7xl mx-auto px-6 text-center mb-20 reveal-title">

        <span class="inline-block text-sm uppercase tracking-[0.35em] text-blue-600 font-semibold bg-blue-50 px-4 py-2 rounded-full">
            {{ __('text.library') }} {{ __('text.sigle_auz') }}
        </span>

        <h1 class="text-4xl md:text-6xl font-black text-gray-800 mt-6 leading-tight">
            {{ __('text.our_team') }}
        </h1>

        <div class="w-24 h-1 bg-blue-600 mx-auto rounded-full mt-5"></div>

        <p class="text-gray-500 mt-6 max-w-3xl mx-auto leading-relaxed text-lg">
           {{ __('text.staff_desc') }}
        </p>
        <!-- PREMIUM CONTACT BUTTON -->
        <div class="mt-10 flex justify-center">

            <a href="#contact-section"
            class="group relative inline-flex items-center gap-3 overflow-hidden rounded-2xl bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-500 px-8 py-4 text-white font-bold shadow-[0_15px_40px_rgba(37,99,235,0.35)] transition duration-500 hover:scale-105 hover:shadow-[0_20px_60px_rgba(37,99,235,0.5)]">

                <!-- GLOW -->
                <span class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition duration-500"></span>

                <!-- ICON -->
                <span class="relative text-lg animate-bounce">
                    ✉️
                </span>

                <!-- TEXT -->
                <span class="relative tracking-wide">
                    {{ __('text.contact_us') }}
                </span>

                <!-- ARROW -->
                <span class="relative transition duration-300 group-hover:translate-y-1">
                    ↓
                </span>

            </a>

        </div>

    </div>

    <!-- STAFF GRID -->
    <div class="max-w-7xl mx-auto px-6 grid sm:grid-cols-2 xl:grid-cols-3 gap-10">

        <!-- PERSON 1 -->
        <div class="group relative bg-white rounded-[32px] border border-gray-100 shadow-sm hover:shadow-2xl transition duration-500 overflow-hidden reveal-card">

            <!-- TOP DESIGN -->
            <div class="h-32 bg-gradient-to-r from-blue-600 to-blue-500"></div>

            <!-- PHOTO -->
            <div class="relative px-6">

                <div class="absolute -top-16 left-6">

                    <div class="p-2 bg-white rounded-3xl shadow-xl ring-4 ring-white">

                        <img
                            src="{{ asset('images/profil/hosea.jpeg') }}"
                            alt="Personnel"
                            class="w-32 h-32 object-cover rounded-2xl"
                        >

                    </div>

                </div>

            </div>

            <!-- CONTENT -->
            <div class="pt-24 px-6 pb-7">

                <span class="inline-block bg-blue-100 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full">
                    Direction
                </span>

                <h2 class="text-2xl font-black text-gray-800 mt-4 leading-snug">
                    RAKOTOARISOA

                </h2>
                <span class="block mt-1 text-lg md:text-xl font-medium text-gray-500 tracking-wide">
                     Tahina Hosea
                </span>


                <p class="text-blue-600 font-semibold mt-2">
                    Directeur de la bibliothèque
                </p>

                <div class="mt-6 border-t border-gray-100 pt-5">

                    <h3 class="text-sm font-bold uppercase tracking-[0.15em] text-gray-500 mb-4">
                        Responsabilités
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600 leading-relaxed">

                        <li>Gestion générale de la bibliothèque</li>

                        <li>Supervision du personnel</li>

                        <li>Gestion des ressources documentaires</li>

                        <li>Organisation des services documentaires</li>

                    </ul>

                </div>

            </div>

        </div>

        <!-- PERSON 2 -->
        <div class="group relative bg-white rounded-[32px] border border-gray-100 shadow-sm hover:shadow-2xl transition duration-500 overflow-hidden reveal-card">

            <div class="h-32 bg-gradient-to-r from-sky-500 to-cyan-500"></div>

            <div class="relative px-6">

                <div class="absolute -top-16 left-6">

                    <div class="p-2 bg-white rounded-3xl shadow-xl ring-4 ring-white">

                        <img
                            src="{{ asset('images/profil/hantamalala.jpeg') }}"
                            alt="Personnel"
                            class="w-32 h-32 object-cover rounded-2xl"
                        >

                    </div>

                </div>

            </div>

            <div class="pt-24 px-6 pb-7">

                <span class="inline-block bg-sky-100 text-sky-700 text-xs font-semibold px-3 py-1 rounded-full">
                  Service Gestion des collections et Traitement documentaire (Physique)
                </span>

                <h2 class="text-2xl font-black text-gray-800 mt-4 leading-snug">
                    RANDRIAMANALINA
                </h2>
                <span class="block mt-1 text-lg md:text-xl font-medium text-gray-500 tracking-wide">
                     Hantamalala
                </span>

                <p class="text-blue-600 font-semibold mt-2">
                    Bibliothécaire
                </p>

                <div class="mt-6 border-t border-gray-100 pt-5">

                    <h3 class="text-sm font-bold uppercase tracking-[0.15em] text-gray-500 mb-4">
                        Responsabilités
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600 leading-relaxed">

                        <li>Organisation des colléctions</li>

                        <li>Enregistrement des documents</li>

                        <li>Assistance (Education, Psychologie, Sociologie, Phylosophie et EGW - REF)</li>



                    </ul>

                </div>

            </div>

        </div>

        <!-- PERSON 3 -->
        <div class="group relative bg-white rounded-[32px] border border-gray-100 shadow-sm hover:shadow-2xl transition duration-500 overflow-hidden reveal-card">

            <div class="h-32 bg-gradient-to-r from-violet-500 to-purple-500"></div>

            <div class="relative px-6">

                <div class="absolute -top-16 left-6">

                    <div class="p-2 bg-white rounded-3xl shadow-xl ring-4 ring-white">

                        <img
                            src="{{ asset('images/profil/vakana.jpeg') }}"
                            alt="Personnel"
                            class="w-32 h-32 object-cover rounded-2xl"
                        >

                    </div>

                </div>

            </div>

            <div class="pt-24 px-6 pb-7">

                <span class="inline-block bg-violet-100 text-violet-700 text-xs font-semibold px-3 py-1 rounded-full">
                    Services aux usagers - Traitement documentaire (Intellectuel)
                </span>

                <h2 class="text-2xl font-black text-gray-800 mt-4 leading-snug">
                    NOMENJANAHARY
                </h2>
                <span class="block mt-1 text-lg md:text-xl font-medium text-gray-500 tracking-wide">
                     Vakana Rosa
                </span>

                <p class="text-blue-600 font-semibold mt-2">
                    Bibliothécaire
                </p>

                <div class="mt-6 border-t border-gray-100 pt-5">

                    <h3 class="text-sm font-bold uppercase tracking-[0.15em] text-gray-500 mb-4">
                        Responsabilités
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600 leading-relaxed">

                        <li>Acceuil et orientation</li>

                        <li>Enregistrement des documents</li>

                        <li>Assistance (Communication, Langue et Droit -REF) </li>



                    </ul>

                </div>

            </div>

        </div>

        <!-- PERSON 4 -->
        <div class="group relative bg-white rounded-[32px] border border-gray-100 shadow-sm hover:shadow-2xl transition duration-500 overflow-hidden reveal-card">

            <div class="h-32 bg-gradient-to-r from-amber-500 to-orange-500"></div>

            <div class="relative px-6">

                <div class="absolute -top-16 left-6">

                    <div class="p-2 bg-white rounded-3xl shadow-xl ring-4 ring-white">

                        <img
                            src="{{ asset('images/profil/faly.jpeg') }}"
                            alt="Personnel"
                            class="w-32 h-32 object-cover rounded-2xl"
                        >

                    </div>

                </div>

            </div>

            <div class="pt-24 px-6 pb-7">

                <span class="inline-block bg-amber-100 text-amber-700 text-xs font-semibold px-3 py-1 rounded-full">
                    Service Circulation, Consultation et Périodiques
                </span>

                <h2 class="text-2xl font-black text-gray-800 mt-4 leading-snug">
                     Veregnantsoa Mamonjiazy
                </h2>
                <span class="block mt-1 text-lg md:text-xl font-medium text-gray-500 tracking-wide">
                     FALY Sahinana
                </span>

                <p class="text-blue-600 font-semibold mt-2">
                    Bibliothécaire
                </p>

                <div class="mt-6 border-t border-gray-100 pt-5">

                    <h3 class="text-sm font-bold uppercase tracking-[0.15em] text-gray-500 mb-4">
                        Responsabilités
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600 leading-relaxed">

                        <li>Gestion du prêt et du retour des documents</li>

                        <li>Gestion des périodiques</li>

                        <li> Assistance documentaire spécialisée Théologie et Réferences Théologie</li>



                    </ul>

                </div>

            </div>

        </div>

        <!-- PERSON 5 -->
        <div class="group relative bg-white rounded-[32px] border border-gray-100 shadow-sm hover:shadow-2xl transition duration-500 overflow-hidden reveal-card">

            <div class="h-32 bg-gradient-to-r from-emerald-500 to-green-500"></div>

            <div class="relative px-6">

                <div class="absolute -top-16 left-6">

                    <div class="p-2 bg-white rounded-3xl shadow-xl ring-4 ring-white">

                        <img
                            src="{{ asset('images/profil/matteouti.jpeg') }}"
                            alt="Personnel"
                            class="w-32 h-32 object-cover rounded-2xl"
                        >

                    </div>

                </div>

            </div>

            <div class="pt-24 px-6 pb-7">

                <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-3 py-1 rounded-full">
                    Service Gestion numérique et technologique

                </span>

                <h2 class="text-2xl font-black text-gray-800 mt-4 leading-snug">
                    RANDRIAMANJATO
                </h2>
                <span class="block mt-1 text-lg md:text-xl font-medium text-gray-500 tracking-wide">
                     Mattéouti
                </span>

                <p class="text-blue-600 font-semibold mt-2">
                    {{ __('text.it_support') }}
                </p>

                <div class="mt-6 border-t border-gray-100 pt-5">

                    <h3 class="text-sm font-bold uppercase tracking-[0.15em] text-gray-500 mb-4">
                        Responsabilités
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600 leading-relaxed">

                        <li>Support informatique et développement</li>

                        <li> Assistance aux usagers: Informatique, Gestion et REF </li>


                        <li>Maintenance technique </li>

                    </ul>

                </div>

            </div>

        </div>

         </br>
        <!-- BENEVOLE 1 -->
        <div class="group relative bg-white rounded-[32px] border border-dashed border-gray-200 shadow-sm hover:shadow-2xl transition duration-500 overflow-hidden reveal-card">

            <div class="h-32 bg-gradient-to-r from-pink-400 to-rose-400"></div>

            <div class="relative px-6">
                <div class="absolute -top-16 left-6">
                    <div class="p-2 bg-white rounded-3xl shadow-xl ring-4 ring-white">
                        <img
                            src="{{ asset('images/profil/jimmie.jpeg') }}"
                            alt="Bénévole"
                            class="w-32 h-32 object-cover rounded-2xl"
                        >
                    </div>
                </div>
            </div>

            <div class="pt-24 px-6 pb-7">

                <span class="inline-block bg-rose-100 text-rose-700 text-xs font-semibold px-3 py-1 rounded-full">
                    Bénévole
                </span>

                <h2 class="text-2xl font-black text-gray-800 mt-4">
                    RAFANOMEZANTSOA

                </h2>
                <span class="block mt-1 text-lg md:text-xl font-medium text-gray-500 tracking-wide">
                    Jimie Emilienne
                </span>

                <p class="text-gray-500 font-semibold mt-2">
                    Assistant bibliothécaire
                </p>

                <div class="mt-6 border-t border-gray-100 pt-5">

                    <h3 class="text-sm font-bold uppercase tracking-[0.15em] text-gray-500 mb-4">
                        Responsabilités
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600">
                        <li>Aide à l’accueil des étudiants</li>
                        <li>Classement des documents</li>
                        <li>Soutien aux activités quotidiennes</li>
                        <li>Responsable de la communication et des médias</li>
                    </ul>

                </div>

            </div>
        </div>
        <!-- BENEVOLE 2 -->
        <div class="group relative bg-white rounded-[32px] border border-dashed border-gray-200 shadow-sm hover:shadow-2xl transition duration-500 overflow-hidden reveal-card">

            <div class="h-32 bg-gradient-to-r from-indigo-400 to-blue-400"></div>

            <div class="relative px-6">
                <div class="absolute -top-16 left-6">
                    <div class="p-2 bg-white rounded-3xl shadow-xl ring-4 ring-white">
                        <img
                            src="{{ asset('images/profil/mendrika.jpeg') }}"
                            alt="Bénévole"
                            class="w-32 h-32 object-cover rounded-2xl"
                        >
                    </div>
                </div>
            </div>

            <div class="pt-24 px-6 pb-7">

                <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full">
                    Bénévole
                </span>

                <h2 class="text-2xl font-black text-gray-800 mt-4">
                   RAKONTONDRAMPARANY

                </h2>
                <span class="block mt-1 text-lg md:text-xl font-medium text-gray-500 tracking-wide">
                     Mendrika Finoana
                </span>

                <p class="text-gray-500 font-semibold mt-2">
                    Assistant bibliothécaire
                </p>

                <div class="mt-6 border-t border-gray-100 pt-5">

                    <h3 class="text-sm font-bold uppercase tracking-[0.15em] text-gray-500 mb-4">
                        Responsabilités
                    </h3>

                    <ul class="space-y-3 text-sm text-gray-600">
                        <li>Aide à l’accueil des étudiants</li>
                        <li>Classement des documents</li>
                        <li>Soutien aux activités quotidiennes</li>
                        <li>Responsable des activités et animations</li>
                    </ul>

                </div>

            </div>
        </div>





    </div>

    <!-- CONTACT SECTION -->
    <div id="contact-section"  class="max-w-7xl mx-auto px-6 mt-24">

        <div class="relative overflow-hidden rounded-[36px] bg-gradient-to-br from-gray-900 via-slate-900 to-black shadow-2xl border border-gray-800">

            <!-- DECOR -->
            <div class="absolute top-0 right-0 w-72 h-72 bg-blue-500/10 blur-3xl rounded-full"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-indigo-500/10 blur-3xl rounded-full"></div>

            <!-- GRID -->
            <div class="relative grid lg:grid-cols-[1.2fr_0.8fr] gap-10 p-6 md:p-10 items-center">


                <!-- LEFT -->
                <div>

                    <span class="inline-block text-sm uppercase tracking-[0.35em] text-blue-300 font-semibold bg-white/10 px-4 py-2 rounded-full">
                        {{ __('text.contact_us') }}
                    </span>



                    <p class="text-gray-400 mt-3 leading-relaxed max-w-xl">
                        {{ __('text.contact_desc') }}
                    </p>


                    <!-- CONTACT LIST -->


                    <div class="grid md:grid-cols-2 gap-3 mt-6">

                        <!-- DIRECTEUR -->
                        <div class="group bg-white/5 hover:bg-white/10 border border-white/10 hover:border-blue-400/20 rounded-xl px-3 py-2.5 transition duration-300 hover:-translate-y-1">
                            <div class="flex items-center gap-3">

                                <div class="w-9 h-9 rounded-xl bg-blue-500/15 border border-blue-400/20 flex items-center justify-center shrink-0">
                                    👨‍💼
                                </div>

                                <div class="min-w-0">
                                    <p class="text-blue-300 text-[10px] uppercase tracking-wider font-bold">
                                        Library Director
                                    </p>

                                    <p class="text-white font-semibold text-sm">
                                        RAKOTOARISOA Tahina Hosea
                                    </p>
                                    <a href="mailto:library@zurcher.edu.mg"
                                    class="block text-gray-400 hover:text-blue-300 text-xs break-all transition">
                                        library@zurcher.edu.mg
                                    </a>

                                    <a href="mailto:library.dir@zurcher.edu.mg"
                                    class="block text-gray-400 hover:text-blue-300 text-xs break-all transition">
                                        hosea.rak@zurcher.edu.mg
                                    </a>

                                    <a href="tel:+261340201906"
                                    class="block text-gray-400 hover:text-green-400 text-xs transition">
                                        (+261) 34 02 019 06
                                    </a>
                                </div>

                            </div>
                        </div>

                        <!-- HANTAMALALA -->
                        <div class="group bg-white/5 hover:bg-white/10 border border-white/10 hover:border-cyan-400/20 rounded-xl px-3 py-2.5 transition duration-300 hover:-translate-y-1">
                            <div class="flex items-center gap-3">

                                <div class="w-9 h-9 rounded-xl bg-cyan-500/15 border border-cyan-400/20 flex items-center justify-center shrink-0">
                                    📚
                                </div>

                                <div class="min-w-0">
                                    <p class="text-cyan-300 text-[10px] uppercase tracking-wider font-bold">
                                        Bibliothécaire
                                    </p>

                                    <p class="text-white font-semibold text-sm">
                                        RANDRIAMANALINA Hantamalala
                                    </p>

                                    <a href="mailto:library@zurcher.edu.mg"
                                    class="block text-gray-400 hover:text-blue-300 text-xs break-all transition">
                                        librarystandard@zurcher.edu.mg
                                    </a>

                                    <a href="mailto:hantamalala.ran@zurcher.edu.mg"
                                    class="block text-gray-400 hover:text-cyan-300 text-xs break-all transition">
                                        hantamalala.ran@zurcher.edu.mg
                                    </a>
                                     <a href="tel:+261340608403"
                                    class="block text-gray-400 hover:text-green-400 text-xs transition">
                                        (+261) 34 06 084 03
                                    </a>
                                </div>

                            </div>
                        </div>

                        <!-- VAKANA -->
                        <div class="group bg-white/5 hover:bg-white/10 border border-white/10 hover:border-violet-400/20 rounded-xl px-3 py-2.5 transition duration-300 hover:-translate-y-1">
                            <div class="flex items-center gap-3">

                                <div class="w-9 h-9 rounded-xl bg-violet-500/15 border border-violet-400/20 flex items-center justify-center shrink-0">
                                    📖
                                </div>

                                <div class="min-w-0">
                                    <p class="text-violet-300 text-[10px] uppercase tracking-wider font-bold">
                                        Bibliothécaire
                                    </p>

                                    <p class="text-white font-semibold text-sm">
                                        NOMENJANAHARY Vakana Rosa
                                    </p>

                                     <a href="mailto:library@zurcher.edu.mg"
                                    class="block text-gray-400 hover:text-blue-300 text-xs break-all transition">
                                        librarystandard@zurcher.edu.mg
                                    </a>

                                    <a href="mailto:vakana.nom@zurcher.edu.mg"
                                    class="block text-gray-400 hover:text-violet-300 text-xs break-all transition">
                                        vakana.nom@zurcher.edu.mg
                                    </a>
                                     <a href="tel:+261334341552"
                                    class="block text-gray-400 hover:text-green-400 text-xs transition">
                                        (+261) 33 43 415 52
                                    </a>
                                </div>

                            </div>
                        </div>

                        <!-- FALY -->
                        <div class="group bg-white/5 hover:bg-white/10 border border-white/10 hover:border-amber-400/20 rounded-xl px-3 py-2.5 transition duration-300 hover:-translate-y-1">
                            <div class="flex items-center gap-3">

                                <div class="w-9 h-9 rounded-xl bg-amber-500/15 border border-amber-400/20 flex items-center justify-center shrink-0">
                                    📑
                                </div>

                                <div class="min-w-0">
                                    <p class="text-amber-300 text-[10px] uppercase tracking-wider font-bold">
                                        Bibliothécaire
                                    </p>

                                    <p class="text-white font-semibold text-sm">
                                        FALY Sahinana Veregnantsoa Mamonjiazy
                                    </p>

                                     <a href="mailto:library@zurcher.edu.mg"
                                    class="block text-gray-400 hover:text-blue-300 text-xs break-all transition">
                                        librarystandard@zurcher.edu.mg
                                    </a>
                                    <a href="mailto:sahinana.fal@zurcher.edu.mg"
                                    class="block text-gray-400 hover:text-amber-300 text-xs break-all transition">
                                        sahinana.fal@zurcher.edu.mg
                                    </a>
                                     <a href="tel:+261387157330"
                                    class="block text-gray-400 hover:text-green-400 text-xs transition">
                                        (+261) 38 71 573 30
                                    </a>
                                </div>

                            </div>
                        </div>

                        <!-- IT -->
                        <div class="group bg-white/5 hover:bg-white/10 border border-white/10 hover:border-emerald-400/20 rounded-xl px-3 py-2.5 transition duration-300 hover:-translate-y-1">
                            <div class="flex items-center gap-3">

                                <div class="w-9 h-9 rounded-xl bg-emerald-500/15 border border-emerald-400/20 flex items-center justify-center shrink-0">
                                    💻
                                </div>

                                <div class="min-w-0">
                                    <p class="text-emerald-300 text-[10px] uppercase tracking-wider font-bold">
                                        IT (Bibliothèque)
                                    </p>

                                    <p class="text-white font-semibold text-sm">
                                        RANDRIAMANJATO Mattéouti
                                    </p>

                                     <a href="mailto:library@zurcher.edu.mg"
                                    class="block text-gray-400 hover:text-blue-300 text-xs break-all transition">
                                        librarystandard@zurcher.edu.mg
                                    </a>
                                    <a href="mailto:matteouti.ran@zurcher.edu.mg"
                                    class="block text-gray-400 hover:text-emerald-300 text-xs break-all transition">
                                        matteouti.ran@zurcher.edu.mg
                                    </a>
                                     <a href="tel:+26132 47 455 13"
                                    class="block text-gray-400 hover:text-green-400 text-xs transition">
                                        (+261) 32 47 455 13
                                    </a>
                                </div>

                            </div>
                        </div>

                    </div>

                </div>



                <!-- MAP -->
                <div class="relative reveal-map lg:mt-6">

                    <!-- GLOW -->
                    <div class="absolute -inset-4 bg-blue-500/20 blur-3xl rounded-[40px]"></div>

                    <!-- MAP CONTAINER -->
                    <div class="relative overflow-hidden rounded-[32px] border border-white/10 shadow-[0_20px_80px_rgba(0,0,0,0.45)] group">

                        <!-- GOOGLE MAP -->
                        <iframe
                            id="googleMap"
                            class="w-full h-[480px] scale-100 group-hover:scale-105 transition duration-[2500ms]"
                            src="https://www.google.com/maps?q=-19.662191497529307,47.16787059884342&hl=fr&z=16&t=k&output=embed"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>

                        <!-- OVERLAY -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/5 to-transparent pointer-events-none"></div>

                        <!-- MAP TYPE SWITCH -->
                        <div class="absolute top-4 left-4 z-20 flex items-center gap-2 flex-wrap">

                            <button
                                onclick="changeMap('m', this)"
                                class="map-btn bg-white/15 text-white hover:bg-white/25">
                                Plan
                            </button>

                            <button
                                onclick="changeMap('k', this)"
                                class="map-btn active-map-btn">
                                Satellite
                            </button>

                            <button
                                onclick="changeMap('h', this)"
                                class="map-btn bg-white/15 text-white hover:bg-white/25">
                                Hybride
                            </button>

                            <button
                                onclick="changeMap('p', this)"
                                class="map-btn bg-white/15 text-white hover:bg-white/25">
                                Terrain
                            </button>

                        </div>

                        <!-- FLOATING CARD -->
                        <div class="absolute top-3 right-3 z-10">

                            <div class="flex items-center gap-3 backdrop-blur-md border border-white/10 rounded-xl shadow-2xl px-3 py-2 bg-black/15">



                                <!-- INFO -->
                                <div class="leading-tight">

                                    <h3 class="font-black text-white text-[12px]">
                                       {{ __('text.home_title') }}
                                    </h3>

                                    <p class="text-[10px] text-gray-200">
                                        PK135 RN7 • Antsirabe
                                    </p>

                                </div>

                                <!-- BUTTON -->
                                <a href="https://maps.google.com/?q=-19.662191497529307,47.16787059884342"
                                target="_blank"
                                class="inline-flex items-center gap-1 bg-blue-600/80 hover:bg-blue-500 text-white text-[10px] font-semibold px-2.5 py-1.5 rounded-lg transition duration-300 hover:scale-105 whitespace-nowrap">

                                    📍 Maps

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    // STAFF SCROLL ANIMATION
    const staffCards = document.querySelectorAll('.reveal-card');
    const titles = document.querySelectorAll('.reveal-title');

    const staffObserver = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                staffObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15
    });

    // cascade effect
    staffCards.forEach((card, index) => {
        card.style.transitionDelay = `${index * 120}ms`;
        staffObserver.observe(card);
    });

    titles.forEach(title => staffObserver.observe(title));

    const maps = document.querySelectorAll('.reveal-map');
    maps.forEach(map => staffObserver.observe(map));

    // CHANGE MAP TYPE
// CHANGE MAP TYPE
    function changeMap(type, element) {

        const iframe = document.getElementById('googleMap');

        iframe.src =
            `https://www.google.com/maps?q=-19.662191497529307,47.16787059884342&hl=fr&z=16&t=${type}&output=embed`;

        // REMOVE ACTIVE STYLE
        document.querySelectorAll('.map-btn').forEach(btn => {

            btn.classList.remove('active-map-btn');

            btn.classList.add('bg-white/15');

        });

        // ADD ACTIVE STYLE
        element.classList.add('active-map-btn');

        element.classList.remove('bg-white/15');
    }
</script>

<style>
    html{
    scroll-behavior: smooth;
}
/* CARD ANIMATION (STAFF) */
.reveal-card {
    opacity: 0;
    transform: translateY(60px) scale(0.95);
    transition: all 0.7s cubic-bezier(0.22, 1, 0.36, 1);
}

.reveal-card.show {
    opacity: 1;
    transform: translateY(0) scale(1);
}

/* IMAGE POP */
.reveal-card img {
    transform: scale(0.9);
    opacity: 0;
    transition: all 0.6s ease;
}

.reveal-card.show img {
    transform: scale(1);
    opacity: 1;
}

/* HEADER ANIMATION */
.reveal-title {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s ease;
}

.reveal-title.show {
    opacity: 1;
    transform: translateY(0);
}

.reveal-card:hover {
    transform: translateY(-8px) scale(1.02);
}

/* MAP REVEAL */
.reveal-map {
    opacity: 0;
    transform: translateX(80px);
    transition: all 1s ease;
}

.reveal-map.show {
    opacity: 1;
    transform: translateX(0);
}

/* MAP BUTTON */

.map-btn{
    padding: 0.55rem 0.9rem;
    border-radius: 0.8rem;
    font-size: 0.72rem;
    font-weight: 600;
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.18);
    transition: all 0.3s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    color: black;
}

.map-btn:hover{
    transform: scale(1.05);
}

/* ACTIVE BUTTON */
.active-map-btn{
    background: rgba(37,99,235,0.9);
    border-color: rgba(96,165,250,0.5);
    color: white;
}
</style>

@endsection

@extends('layouts.app')

@section('title', __('text.faq_title'))

@section('content')

<div class="max-w-6xl mx-auto px-6 pt-2 py-8">

    <!-- HEADER
    <div class="text-center mb-4">

        <h1 class="text-3xl md:text-4xl font-bold text-blue-600 mb-2">
            {{ __('text.faq_title') }}
        </h1>

        <p class="text-gray-900 max-w-2xl mx-auto text-base">
            {{ __('text.faq_intro') }}
        </p>

    </div>
    -->

    <!-- CARD INFO -->
    <div class="relative bg-gradient-to-br from-slate-900 to-slate-800 text-gray-200 border border-slate-700 rounded-3xl p-6 md:p-8 shadow-xl mb-6 overflow-hidden">

        <!-- glow -->
        <div class="absolute top-0 right-0 w-40 h-40 bg-blue-500/20 rounded-full blur-3xl"></div>

        <!--
        <h2 class="text-2xl font-semibold text-white mb-8">
            {{ __('text.about_library') }}
        </h2>
        -->

        <div class="grid md:grid-cols-2 gap-10">


            <!-- LEFT -->
            <div class="space-y-6" x-data="{ openPlan:false  } ">

                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">
                        {{ __('text.university') }}
                    </p>

                    <p class="font-medium text-white">
                        {{ __('text.auz') }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">
                        {{ __('text.library') }}
                    </p>

                    <p class="font-medium text-white">
                        Paul Pichot
                    </p>
                </div>

                <div>

                    <p class="text-xs text-gray-400 uppercase tracking-wide">
                        {{ __('text.funding') }}
                    </p>

                    <p class="text-sm mb-4">
                        {{ __('text.funded') }}
                    </p>

                    <!-- IMAGE -->
                    <div class="relative rounded-xl overflow-hidden border border-slate-700 shadow-md">

                        <img
                            src="{{ asset('images/library/library.jpeg') }}"
                            alt="Funding Project"
                            class="w-full h-49 object-cover hover:scale-105 transition duration-500">

                        <div class="absolute inset-0 bg-black/30"></div>

                        <!-- PLAN + DATE -->
                        <div class="absolute bottom-3 left-3 flex items-center gap-2">



                                <!-- DATE -->
                            <div class="inline-flex items-center gap-2
                                    px-3 py-1.5
                                    rounded-xl
                                bg-slate-900/80 backdrop-blur-lg
                                    border border-slate-600/50
                                    shadow-lg">

                            <i class="fa-regular fa-calendar text-blue-400"></i>

                                <span class="text-xs font-medium text-white">
                                    27 May 2014
                                </span>

                            </div>


                        </div>

                    </div>

                </div>


                <!-- MODAL -->
                <div
                    x-show="openPlan"
                    x-transition.opacity
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80"
                    style="display:none;">

                    <!-- BACKDROP -->
                    <div
                        class="absolute inset-0"
                        @click="openPlan = false">
                    </div>

                    <!-- CONTENT -->
                    <div
                        x-transition.scale
                        class="relative bg-slate-900 border border-slate-700
                            rounded-2xl overflow-hidden shadow-2xl
                            max-w-7xl w-full">

                        <!-- HEADER -->
                        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-700">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-blue-500/20 flex items-center justify-center">
                                    <i class="fa-solid fa-map-location-dot text-blue-400"></i>
                                </div>

                                <div>
                                    <h3 class="text-white font-semibold">
                                        {{ __('text.site_map') }}
                                    </h3>

                                    <p class="text-xs text-gray-400">
                                        Bibliothèque Paul Pichot
                                    </p>
                                </div>

                            </div>

                            <button
                                @click="openPlan = false"
                                class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-slate-700 text-white transition">

                                <i class="fa-solid fa-xmark"></i>

                            </button>

                        </div>

                        <!-- IMAGE -->
                        <div class="p-4 bg-slate-950">

                            <img
                                src="{{ asset('images/plan/plan-masse.png') }}"
                                alt="Plan de masse"
                                class="w-full max-h-[80vh] object-contain rounded-xl">

                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="space-y-6">

                <!-- INAUGURATED -->
                <div>
                    <p class="text-xs text-blue-300 uppercase tracking-wide mb-2">
                        {{ __('text.inaugurated_by') }}
                    </p>

                    <div class="space-y-3 text-sm leading-relaxed">

                        <div>
                            <p class="text-white font-medium">
                                Mme RASOAZANANERA M. Monique
                            </p>
                            <p class="text-gray-400">
                                Honorable Higher Education and Scientific Research Minister, Republic of Madagascar
                            </p>
                        </div>

                        <div>
                            <p class="text-white font-medium">
                                Mr. MAHAFALY S. Olivier
                            </p>
                            <p class="text-gray-400">
                                Honorable Home and Decentralization Minister
                            </p>
                        </div>

                    </div>
                </div>

                <!-- DEDICATED -->
                <div>
                    <p class="text-xs text-blue-300 uppercase tracking-wide mb-2">
                        {{ __('text.dedicated_by') }}
                    </p>

                    <div class="space-y-3 text-sm leading-relaxed">

                        <div>
                            <p class="text-white font-medium">
                                Dr RATSARA S. Paul
                            </p>
                            <p class="text-gray-400">
                                President, Southern Africa - Indian Ocean Division
                            </p>
                        </div>

                        <div>
                            <p class="text-white font-medium">
                                Dr MACHAMIRE Paminus
                            </p>
                            <p class="text-gray-400">
                                Vice-President
                            </p>
                        </div>

                        <div>
                            <p class="text-white font-medium">
                                Dr MAPHOSA Solomon
                            </p>
                            <p class="text-gray-400">
                                Executive Secretary
                            </p>
                        </div>

                        <div>
                            <p class="text-white font-medium">
                                Pastor HERINIRINA Jasmin
                            </p>
                            <p class="text-gray-400">
                                President, Indian Ocean Union Conference
                            </p>
                        </div>

                    </div>
                </div>

            </div>

        </div>



    </div>

    <div x-data="{ openGuide:false, openPlan:false,openHistory:false }">
        <!-- SEARCH -->
        <!-- ACTION BAR -->
        <div class="flex flex-col xl:flex-row items-center gap-4 mb-8">

            <!-- SEARCH -->
            <div class="relative flex-1 w-full">

                <input
                    type="text"
                    id="faqSearch"
                    placeholder="{{ __('text.search_faq') }}"
                    class="w-full pl-12 pr-4 py-3
                        rounded-2xl
                        border border-slate-700
                        bg-slate-900/90
                        text-white
                        placeholder:text-gray-500
                        focus:ring-2 focus:ring-blue-500
                        focus:border-blue-500
                        outline-none
                        shadow-lg">

                <i class="fa-solid fa-magnifying-glass
                    absolute left-4 top-1/2 -translate-y-1/2
                    text-gray-400">
                </i>

            </div>

            <!-- BUTTONS -->
            <div class=p-2 flex flex-wrap gap-2">

                <!-- GUIDE -->
                <button
                    @click="openGuide = true"
                    class="group inline-flex items-center gap-2
                    px-4 py-2.5 rounded-xl text-sm
                    bg-emerald-600 hover:bg-emerald-500
                    text-white font-medium
                    shadow-lg shadow-emerald-500/20
                    transition-all duration-300 hover:scale-105">

                    <i class="fa-solid fa-book-open-reader
                        transition-transform duration-300
                        group-hover:rotate-6"></i>

                    <span>{{ __('text.guide_user') }}</span>

                </button>

                <!-- PLAN -->
                <button
                    @click="openPlan = true"
                    class="group inline-flex items-center gap-2
                    px-4 py-2.5 rounded-xl text-sm
                    bg-blue-600 hover:bg-blue-500
                    text-white font-medium
                    shadow-lg shadow-blue-500/20
                    transition-all duration-300 hover:scale-105">

                    <i class="fa-solid fa-map-location-dot
                        transition-all duration-300
                        group-hover:-translate-y-1">
                    </i>

                    <span>{{ __('text.site_map') }}</span>

                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-300 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-cyan-300"></span>
                    </span>

                </button>

                <!-- HISTORY -->
                <button
                    @click="openHistory = true"
                    class="group inline-flex items-center gap-2
                    px-4 py-2.5 rounded-xl text-sm
                    bg-amber-600 hover:bg-amber-500
                    text-white font-medium
                    shadow-lg shadow-amber-500/20
                    transition-all duration-300 hover:scale-105">

                    <i class="fa-solid fa-landmark
                        transition-transform duration-300
                        group-hover:scale-110">
                    </i>

                    <span>History</span>

                </button>

            </div>

        </div>
        <!-- HISTORY MODAL -->
        <div
                    x-show="openHistory"
                    x-transition.opacity
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80"
                    style="display:none;">

                    <!-- BACKDROP -->
                    <div
                        class="absolute inset-0"
                        @click="openHistory = false">
                    </div>

                    <!-- CONTENT -->
                    <div
                        x-transition.scale
                        class="relative bg-slate-900 border border-slate-700
                            rounded-2xl shadow-2xl
                            max-w-6xl w-full overflow-hidden">

                        <!-- HEADER -->
                        <div class="flex items-center justify-between p-5 border-b border-slate-700">

                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 rounded-xl bg-amber-500/20 flex items-center justify-center">
                                    <i class="fa-solid fa-landmark text-amber-400"></i>
                                </div>

                                <div>
                                    <h3 class="text-white font-semibold">
                                        Historique de la Bibliothèque
                                    </h3>

                                    <p class="text-xs text-gray-400">
                                        Bibliothèque Paul Pichot
                                    </p>
                                </div>

                            </div>

                            <button
                                @click="openHistory = false"
                                class="w-10 h-10 rounded-xl bg-slate-800 hover:bg-slate-700 text-white transition">

                                <i class="fa-solid fa-xmark"></i>

                            </button>

                        </div>

                        <!-- BODY -->
                        <div class="max-h-[80vh] overflow-y-auto p-6">
                            <div class="grid lg:grid-cols-3 gap-8">

                                <!-- PHOTO -->
                                <div>

                                    <img
                                        src="{{ asset('images/history/sahondra.jpg') }}"
                                        alt="Razafindrabiby  Sahondra"
                                        class="w-full rounded-2xl shadow-xl border border-slate-700">

                                    <div class="mt-4 text-center">

                                        <h4 class="text-lg font-semibold text-white">
                                            Razafindrabiby  Sahondra
                                        </h4>
                                        <!--
                                        <p class="text-gray-400 text-sm">
                                            The library's namesake
                                        </p>
                                        -->


                                    </div>

                                </div>

                                <!-- TEXT -->
                                <div class="lg:col-span-2">

                                    <div class="mb-6">

                                        <h2 class="text-3xl font-bold text-white mt-4">
                                            De 1996 à aujourd'hui
                                        </h2>

                                        <p class="text-gray-400 mt-2">
                                            Une évolution continue vers l'excellence académique et l'innovation documentaire.
                                        </p>
                                    </div>

                                    <div class="space-y-8">

                                        <!-- 1996 -->
                                        <div class="relative pl-8 border-l-2 border-blue-500">

                                            <div class="absolute -left-3 top-1 w-5 h-5 rounded-full bg-blue-500"></div>

                                            <h3 class="text-xl font-semibold text-blue-300">
                                                1996 — Les débuts
                                            </h3>

                                            <p class="mt-2 text-gray-300 leading-relaxed">
                                                L'histoire de la bibliothèque de l'Université Adventiste Zurcher débute en 1996 avec
                                                l'intégration des ouvrages de l'ancien Séminaire Adventiste de Soamanandrariny.
                                                Installée au sein du CARS (College Adventiste Rajoelison Soamanandrariny),
                                                elle fonctionnait grâce à l'engagement volontaire des étudiants en théologie.
                                            </p>

                                        </div>

                                        <!-- 1998 -->
                                        <div class="relative pl-8 border-l-2 border-blue-500">

                                            <div class="absolute -left-3 top-1 w-5 h-5 rounded-full bg-blue-500"></div>

                                            <h3 class="text-xl font-semibold text-blue-300">
                                                1998 — Professionnalisation
                                            </h3>

                                            <p class="mt-2 text-gray-300 leading-relaxed">
                                                La nomination de Mme Sahondra Razafindrabiby marque le début d'une gestion
                                                documentaire professionnelle. Formée à l'Institut Adventiste de Collonges-sous-Salève,
                                                elle met en place une organisation technique rigoureuse.
                                            </p>

                                            <p class="mt-3 text-gray-300 leading-relaxed">
                                                Cette période est également marquée par l'arrivée de collections provenant du
                                                Séminaire de Maurice et par d'importants dons internationaux,
                                                notamment un conteneur de livres en provenance des États-Unis.
                                            </p>

                                        </div>

                                        <!-- 2000 -->
                                        <div class="relative pl-8 border-l-2 border-blue-500">

                                            <div class="absolute -left-3 top-1 w-5 h-5 rounded-full bg-blue-500"></div>

                                            <h3 class="text-xl font-semibold text-blue-300">
                                                2000 – 2010 — Consolidation
                                            </h3>

                                            <p class="mt-2 text-gray-300 leading-relaxed">
                                                Sous la direction de responsables engagées telles que Daisy Zamora et Evelyn Pelayo,
                                                la bibliothèque renforce son organisation pour répondre aux besoins croissants
                                                de la communauté universitaire.
                                            </p>

                                        </div>

                                        <!-- 2014 -->
                                        <div class="relative pl-8 border-l-2 border-amber-500">

                                            <div class="absolute -left-3 top-1 w-5 h-5 rounded-full bg-amber-500"></div>

                                            <h3 class="text-xl font-semibold text-amber-300">
                                                27 Mai 2014 — Inauguration du bâtiment actuel
                                            </h3>

                                            <p class="mt-2 text-gray-300 leading-relaxed">
                                                Date historique pour l'UAZ : inauguration officielle de l'actuel bâtiment
                                                de la bibliothèque Paul Pichot.
                                            </p>

                                            <p class="mt-3 text-gray-300 leading-relaxed">
                                                Ce complexe moderne, financé grâce à la générosité de l'Église Adventiste mondiale,
                                                offre désormais des espaces de recherche et d'étude conformes aux standards
                                                universitaires internationaux.
                                            </p>

                                        </div>

                                        <!-- 2016 -->
                                        <div class="relative pl-8 border-l-2 border-green-500">

                                            <div class="absolute -left-3 top-1 w-5 h-5 rounded-full bg-green-500"></div>

                                            <h3 class="text-xl font-semibold text-green-300">
                                                2016 — Modernisation numérique
                                            </h3>

                                            <p class="mt-2 text-gray-300 leading-relaxed">
                                                La bibliothèque adopte le logiciel PMB (Système Intégré de Gestion de Bibliothèque).
                                                Grâce à la collaboration avec le CIDST, le personnel bénéficie d'une formation
                                                spécialisée en techniques documentaires informatisées.
                                            </p>

                                            <p class="mt-3 text-gray-300 leading-relaxed">
                                                Cette transformation est renforcée par des partenariats avec l'AMOPA,
                                                ADRA Madagascar et la famille Colin Radford.
                                            </p>

                                        </div>

                                        <!-- 2025 -->
                                        <div class="relative pl-8 border-l-2 border-cyan-500">

                                            <div class="absolute -left-3 top-1 w-5 h-5 rounded-full bg-cyan-500 animate-pulse"></div>

                                            <h3 class="text-xl font-semibold text-cyan-300">
                                                Depuis Juin 2025 — Nouvelle ère numérique
                                            </h3>

                                            <p class="mt-2 text-gray-300 leading-relaxed">
                                                Sous la direction du Pasteur Tahina Hosea RAKOTOARISOA,
                                                la bibliothèque poursuit sa transformation numérique en développant
                                                un modèle hybride associant ressources physiques et numériques.
                                            </p>

                                            <p class="mt-3 text-gray-300 leading-relaxed">
                                                Grâce à son intégration au réseau ALERA et à la collaboration avec
                                                l'Université Adventiste d'Afrique (AUA), les usagers bénéficient désormais
                                                d'un accès privilégié à des bases de données internationales telles que
                                                ProQuest, ouvrant la bibliothèque sur les réseaux mondiaux du savoir.
                                            </p>

                                        </div>

                                    </div>

                                </div>
                            </div>

                        </div>

                    </div>

        </div>
        <!-- GUIDE MODAL -->
        <div
            x-show="openGuide"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80"
            style="display:none;">

            <div
                class="absolute inset-0"
                @click="openGuide = false">
            </div>

            <div
                x-transition.scale
                class="relative bg-slate-800 rounded-2xl shadow-2xl max-w-3xl w-full max-h-[85vh] overflow-hidden">

                <!-- Header -->
                <div class="flex items-center justify-between p-5 border-b border-slate-700">

                    <h3 class="text-xl font-semibold text-white">
                        📖 {{ __('text.guide_user') }}
                    </h3>

                    <button
                        @click="openGuide = false"
                        class="w-10 h-10 rounded-lg hover:bg-slate-700 text-white transition">
                        <i class="fa-solid fa-xmark"></i>
                    </button>

                </div>

                <!-- Body -->
                <div class="p-6 overflow-y-auto max-h-[65vh] space-y-6 text-gray-200">

                    <!-- Comportement -->
                    <div>
                        <h4 class="font-semibold text-lg text-white mb-3">
                            🤝 Comportement
                        </h4>

                        <ul class="space-y-2">
                            <li>🤫 Respecter le silence dans les salles de lecture.</li>
                            <li>📵 Mettre les téléphones en mode silencieux et passer les appels à l'extérieur.</li>
                            <li>👕 Porter une tenue correcte et respectueuse des valeurs de l'université.</li>
                            <li>😊 Faire preuve de courtoisie envers les autres usagers et le personnel.</li>
                        </ul>
                    </div>

                    <!-- Locaux -->
                    <div>
                        <h4 class="font-semibold text-lg text-white mb-3">
                            🏛️ Espaces de la bibliothèque
                        </h4>

                        <ul class="space-y-2">
                            <li>🍔 Nourriture et boissons interdites (seule l'eau en bouteille fermée est autorisée).</li>
                            <li>🪑 Remettre les chaises et le mobilier à leur place après utilisation.</li>
                            <li>🧹 Maintenir les espaces propres.</li>
                            <li>🎒 Déposer les sacs et objets volumineux dans les espaces prévus.</li>
                            <li>⏳ Une place laissée inoccupée plus de 30 minutes peut être libérée.</li>
                            <li>🎒 Ne jamais laisser ses effets personnels sans surveillance.</li>
                        </ul>
                    </div>

                    <!-- Documents -->
                    <div>
                        <h4 class="font-semibold text-lg text-white mb-3">
                            📚 Documents
                        </h4>

                        <ul class="space-y-2">
                            <li>🚫 Ne pas écrire, corner ou détériorer les ouvrages.</li>
                            <li>📑 Ne pas utiliser de marque-pages adhésifs.</li>
                            <li>📖 Limiter à quatre ouvrages simultanément sur une même table.</li>
                            <li>⏰ Respecter les délais d'emprunt et de retour.</li>
                        </ul>
                    </div>

                    <!-- Informatique -->
                    <div>
                        <h4 class="font-semibold text-lg text-white mb-3">
                            💻 Matériel informatique
                        </h4>

                        <ul class="space-y-2">
                            <li>🎓 Utiliser les ordinateurs uniquement à des fins académiques ou de recherche.</li>
                            <li>🚫 Ne pas installer de logiciels sans autorisation.</li>
                            <li>🚫 Ne pas consulter de contenus inappropriés.</li>
                            <li>⚡ Utiliser uniquement les prises et équipements autorisés.</li>
                        </ul>
                    </div>

                    <!-- Sanctions -->
                    <div class="rounded-xl bg-red-900/30 border border-red-700 p-4">

                        <h4 class="font-semibold text-red-300 mb-2">
                            ⚠️ Discipline
                        </h4>

                        <p class="text-sm leading-6">
                            Toute dégradation des documents, tentative de vol, non-respect du règlement
                            ou comportement perturbateur peut entraîner une suspension de l'accès à la
                            bibliothèque ainsi que des sanctions disciplinaires conformément au règlement
                            intérieur de l'université.
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- PLAN MODAL -->
        <div
            x-show="openPlan"
            x-transition.opacity
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80"
            style="display:none;">

            <div
                class="absolute inset-0"
                @click="openPlan = false">
            </div>

            <div
                x-transition.scale
                class="relative bg-slate-900 border border-slate-700
                    rounded-2xl shadow-2xl
                    max-w-6xl w-full overflow-hidden">

                <div class="flex items-center justify-between p-5 border-b border-slate-700">

                    <h3 class="text-xl font-semibold text-white">
                        🗺️ {{ __('text.site_map') }}
                    </h3>

                    <button
                        @click="openPlan = false"
                        class="w-10 h-10 rounded-lg bg-slate-800 hover:bg-slate-700 text-white transition">

                        <i class="fa-solid fa-xmark"></i>

                    </button>

                </div>

                <div class="p-4">

                    <img
                        src="{{ asset('images/plan/plan-masse.png') }}"
                        alt="Plan de masse"
                        class="w-full max-h-[80vh] object-contain rounded-xl">

                </div>

            </div>
        </div>



        <!-- FAQ -->
        <div id="faqContainer" class="space-y-4">

            @foreach (['1','2','3','4'] as $i)
            <div class="faq-item group border border-slate-700 rounded-2xl overflow-hidden transition duration-300 hover:shadow-xl">

                <button onclick="toggleFaq(this)"
                    class="w-full px-6 py-5 flex justify-between items-center text-left bg-slate-800 text-gray-200 group-hover:bg-slate-700">

                    <span class="font-medium text-white">
                        {{ __('text.q'.$i) }}
                    </span>

                    <span class="icon text-gray-400 text-xl transition-transform duration-300">
                        +
                    </span>
                </button>

                <div class="faq-content max-h-0 overflow-hidden px-6 bg-slate-900 text-slate-200 leading-relaxed border-t border-slate-700 transition-all duration-500 ease-in-out">

                    <div class="py-4 opacity-0 transition-opacity duration-700 ease-[cubic-bezier(0.4,0,0.2,1)]">
                        {!! __('text.a'.$i) !!}
                    </div>

                </div>

            </div>
            @endforeach

        </div>

</div>

<!-- SCRIPT -->
<script>
function toggleFaq(btn) {
    const content = btn.nextElementSibling;
    const inner = content.querySelector('div');
    const icon = btn.querySelector('.icon');

    const isOpen = content.style.maxHeight && content.style.maxHeight !== "0px";

    // fermer tous les autres (option pro 😏)
    document.querySelectorAll('.faq-content').forEach(el => {
        el.style.maxHeight = null;
        el.querySelector('div').style.opacity = 0;
    });

    document.querySelectorAll('.icon').forEach(i => {
        i.style.transform = 'rotate(0deg)';
    });

    if (!isOpen) {
        content.style.maxHeight = content.scrollHeight + "px";
        inner.style.opacity = 1;
        icon.style.transform = 'rotate(45deg)';
    }
}

// SEARCH
document.getElementById('faqSearch').addEventListener('input', function() {
    const value = this.value.toLowerCase();

    document.querySelectorAll('.faq-item').forEach(item => {
        item.style.display = item.innerText.toLowerCase().includes(value)
            ? 'block'
            : 'none';
    });
});
</script>

@endsection

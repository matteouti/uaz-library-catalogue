<footer class="bg-gradient-to-b from-gray-900 to-black text-gray-300 mt-20 border-t border-gray-800 pb-8">
    <div class="max-w-7xl mx-auto px-6 py-14">

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">

            <!-- ABOUT -->
            <div>

                <div class="flex items-center gap-3 mb-4">

                    <img
                        src="{{ asset('images/logo_biblio.png') }}"
                        alt="Logo Bibliothèque"
                        class="w-12 h-12 object-contain"
                    >

                    <div>

                        <h3 class="text-white font-bold text-lg">
                            {{ __('text.library') }}
                        </h3>

                        <p class="text-xs text-gray-400">
                           {{ __('text.auz') }}
                        </p>

                    </div>

                </div>

                <p class="text-sm leading-relaxed text-gray-400">
                    {{ __('text.footer_text') }}
                </p>
                <span class="text-pink-400 text-lg">📍</span>

                 <div>
                    <p class="text-gray-200 leading-relaxed">
                        PK135, Route Nationale 7<br>
                     Antsirabe, Madagascar
                    </p>
                </div>
            </div>

            <!-- NAVIGATION -->
            <div>

                <h3 class="text-white font-semibold text-lg mb-4">
                    Navigation
                </h3>

                <ul class="space-y-3 text-sm">

                    <li>
                        <a href="/"
                        class="group flex items-center gap-2 text-gray-400
                                hover:text-white transition-all duration-300">

                            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full opacity-0
                                        group-hover:opacity-100 transition"></span>

                            <span class="group-hover:translate-x-1 transition">
                                {{ __('text.home') }}
                            </span>
                        </a>
                    </li>

                    <li>
                        <a href="/books"
                        class="group flex items-center gap-2 text-gray-400
                                hover:text-white transition-all duration-300">

                            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full opacity-0
                                        group-hover:opacity-100 transition"></span>

                            <span class="group-hover:translate-x-1 transition">
                                {{ __('text.search_books') }}
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="/books/by-sections"
                        class="group flex items-center gap-2 text-gray-400
                                hover:text-white transition-all duration-300">

                            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full opacity-0
                                        group-hover:opacity-100 transition"></span>

                            <span class="group-hover:translate-x-1 transition">
                                {{ __('text.books_by_section') }}
                            </span>
                        </a>
                    </li>

                    <li>
                        <a href="/promotions"
                        class="group flex items-center gap-2 text-gray-400
                                hover:text-white transition-all duration-300">

                            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full opacity-0
                                        group-hover:opacity-100 transition"></span>

                            <span class="group-hover:translate-x-1 transition">
                                {{ __('text.graduating_classes') }}
                            </span>
                        </a>
                    </li>

                    <li>
                        <a href="/staff"
                        class="group flex items-center gap-2 text-gray-400
                                hover:text-white transition-all duration-300">

                            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full opacity-0
                                        group-hover:opacity-100 transition"></span>

                            <span class="group-hover:translate-x-1 transition">
                                {{ __('text.staff') }}
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="/hour"
                        class="group flex items-center gap-2 text-gray-400
                                hover:text-white transition-all duration-300">

                            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full opacity-0
                                        group-hover:opacity-100 transition"></span>

                            <span class="group-hover:translate-x-1 transition">
                                {{ __('text.hour') }}
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="/faq"
                        class="group flex items-center gap-2 text-gray-400
                                hover:text-white transition-all duration-300">

                            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full opacity-0
                                        group-hover:opacity-100 transition"></span>

                            <span class="group-hover:translate-x-1 transition">
                                {{ __('text.faq') }}
                            </span>
                        </a>
                    </li>
                    <!--
                    <li>
                        <a href="/dashboard"
                        class="group flex items-center gap-2 text-gray-400
                                hover:text-white transition-all duration-300">

                            <span class="w-1.5 h-1.5 bg-blue-400 rounded-full opacity-0
                                        group-hover:opacity-100 transition"></span>

                            <span class="group-hover:translate-x-1 transition">
                                Dashboard
                            </span>
                        </a>
                    </li>
                    -->

                </ul>

            </div>




            <!-- UNIVERSITÉ -->
            <div>

                <!-- HEADER -->
                <div class="flex items-center gap-3 mb-5">

                    <img
                        src="{{ asset('images/logo_uaz.png') }}"
                        alt="Logo Université Zurcher"
                        class="w-10 h-10 object-contain bg-white rounded-full p-1 shadow-sm"
                    >

                    <div>
                        <h3 class="text-white font-semibold text-lg">
                              {{ __('text.sigle_auz') }}
                        </h3>

                        <p class="text-xs text-gray-500">
                              {{ __('text.auz') }}
                        </p>
                    </div>

                </div>

                <!-- LIENS -->
                <ul class="space-y-3 text-sm mb-5">

                    <li>
                        <a href="https://www.zurcher.edu.mg"
                        target="_blank"
                        class="flex items-start gap-2 text-gray-400 hover:text-white transition group">

                            <span class="group-hover:scale-110 transition mt-0.5">🌐</span>

                            <div>
                                <span class="block group-hover:translate-x-1 transition">
                                    {{ __('text.official_site') }}
                                </span>

                                <p class="text-xs text-gray-500 mt-1">
                                    Université Adventiste Zurcher
                                </p>
                            </div>

                        </a>
                    </li>

                </ul>
                 <!-- LIENS -->
                <ul class="space-y-3 text-sm mb-5">

                    <li>
                        <a href="https://www.facebook.com/uazsambaina"
                        target="_blank"
                        class="flex items-start gap-2 text-gray-400 hover:text-white transition group">

                            <i class="fa-brands fa-facebook"></i>

                            <div>
                                <span class="block group-hover:translate-x-1 transition">
                                    {{ __('text.official_page') }}
                                </span>

                                <p class="text-xs text-gray-500 mt-1">
                                    Université Adventiste Zurcher
                                </p>
                            </div>

                        </a>
                    </li>

                </ul>

                <!-- CONTACT -->
                <div class="pt-5 border-t border-gray-800 space-y-4 text-sm">

                    <!-- EMAIL 1 -->
                    <div class="flex items-start gap-3">

                        <span>📧</span>

                        <div>
                            <p class="text-gray-200 hover:text-white transition">
                                registrar@zurcher.edu.mg
                            </p>

                            <p class="text-xs text-gray-500">
                                {{ __('text.registrar') }}
                            </p>
                        </div>

                    </div>

                    <!-- EMAIL 2 -->
                    <div class="flex items-start gap-3">

                        <span>📨</span>

                        <div>
                            <p class="text-gray-200 hover:text-white transition">
                                office@zurcher.edu.mg
                            </p>

                            <p class="text-xs text-gray-500">
                                 {{ __('text.administration') }}
                            </p>
                        </div>

                    </div>

                    <!-- TÉLÉPHONE -->
                    <div class="flex items-start gap-3">

                        <span>📞</span>

                        <div class="space-y-1">

                            <a href="tel:+261347607698"
                            class="block text-gray-200 hover:text-blue-400 transition">
                                (+261) 34 76 076 98
                            </a>

                            <a href="tel:+261344600008"
                            class="block text-gray-200 hover:text-blue-400 transition">
                                (+261) 34 46 000 08
                            </a>

                            <p class="text-xs text-gray-500">
                                {{ __('text.home_standard') }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            <!-- CONTACT - LIBRARY (BOOSTED) -->
            <!-- CONTACT - LIBRARY -->
            <div class="space-y-3 text-sm">

                <div class="flex items-center gap-3 mb-5">

                    <div class="w-10 h-10 flex items-center justify-center rounded-xl
                                                text-blue-400 text-xl shadow-inner">
                        <img
                            src="{{ asset('images/logo_biblio.png') }}"
                            alt="Logo Bibliothèque"
                            class="w-12 h-12 object-contain"
                        >

                    </div>

                    <div>
                        <h3 class="text-white font-semibold text-lg">
                            {{ __('text.library_contact') ?? 'Library Contact' }}
                        </h3>

                        <p class="text-xs text-gray-400">
                            Assistance & informations
                        </p>
                    </div>

                </div>

                <!-- DIRECTION -->
                <div class="flex items-start gap-3 group p-3 rounded-xl
                            bg-white/5 border border-white/10
                            hover:border-blue-500/30 hover:bg-white/10 transition">

                    <span class="text-blue-400 text-lg group-hover:scale-110 transition">
                        <i class="fa-solid fa-user-tie"></i>
                    </span>

                    <div>
                        <p class="text-white font-semibold">
                            Direction
                        </p>

                        <a href="mailto:library@zurcher.edu.mg"
                        class="flex items-center gap-2 text-gray-200 hover:text-blue-400 transition font-medium mt-1">
                            <i class="fa-regular fa-envelope text-xs"></i>
                            <span>library@zurcher.edu.mg</span>
                        </a>

                        <a href="tel:+261340201906"
                        class="flex items-center gap-2 text-gray-400 hover:text-green-400 transition mt-1">
                            <i class="fa-solid fa-phone text-xs"></i>
                            <span>(+261) 34 02 019 06</span>
                        </a>
                    </div>

                </div>r

                <!-- STANDARD -->
                <div class="flex items-start gap-3 group p-3 rounded-xl
                            bg-white/5 border border-white/10
                            hover:border-green-500/30 hover:bg-white/10 transition">

                    <span class="text-green-400 text-lg group-hover:scale-110 transition shrink-0">
                        <i class="fa-solid fa-envelope-circle-check"></i>
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="text-white font-semibold">
                            Standard
                        </p>

                        <a href="mailto:librarystandard@zurcher.edu.mg"
                        class="flex items-start gap-2 text-gray-200 hover:text-green-400
                                transition font-medium mt-1 min-w-0">
                            <i class="fa-regular fa-envelope text-xs mt-1 shrink-0"></i>

                            <span class="break-all text-sm sm:text-base">
                                librarystandard@zurcher.edu.mg
                            </span>
                        </a>
                    </div>

                </div>

                <!-- TECHNIQUE -->
                <div class="flex items-start gap-3 group p-3 rounded-xl
                            bg-white/5 border border-white/10
                            hover:border-indigo-500/30 hover:bg-white/10 transition">

                    <span class="text-indigo-400 text-lg group-hover:scale-110 transition shrink-0">
                        <i class="fa-solid fa-laptop-code"></i>
                    </span>

                    <div class="min-w-0 flex-1">
                        <p class="text-white font-semibold">
                            Technique
                        </p>

                        <a href="mailto:matteouti.ran@zurcher.edu.mg"
                        class="flex items-start gap-2 text-gray-200 hover:text-indigo-400
                                transition font-medium mt-1 min-w-0">
                            <i class="fa-regular fa-envelope text-xs mt-1 shrink-0"></i>

                            <span class="break-all text-sm sm:text-base">
                                matteouti.ran@zurcher.edu.mg
                            </span>
                        </a>
                    </div>

                </div>

                <!-- FACEBOOK -->
                <div class="flex items-start gap-3 group p-3 rounded-xl
                            bg-blue-500/10 border border-blue-500/20
                            hover:border-blue-500/40 hover:bg-blue-500/15 transition">

                    <span class="text-blue-500 text-xl group-hover:scale-110 transition">
                        <i class="fa-brands fa-facebook"></i>
                    </span>

                    <div>
                        <a href="https://www.facebook.com/groups/1162881905094204"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-gray-200 hover:text-blue-400 transition font-medium">
                            Facebook Group
                        </a>

                        <p class="text-xs text-gray-500">
                            {{ __('text.library_facebook_group') }}
                        </p>
                    </div>

                </div>

            </div>


        </div>

    </div>

    <!-- BOTTOM -->
    <div class="border-t border-gray-800">

        <div class="max-w-7xl mx-auto px-6 py-5">

            <div class="flex flex-col md:flex-row items-center justify-between gap-3 text-sm">

                <p class="text-gray-500 text-center md:text-left">
                    © AUZ {{ date('Y') }} All Rights Reserved
                </p>

                <p class="text-gray-600 text-xs">
                    {{ __('text.library') }} Paul Pichot —
                    {{ __('text.auz') }}
                </p>

            </div>

        </div>

    </div>

</footer>

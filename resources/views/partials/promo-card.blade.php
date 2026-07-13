<div
    class="group relative w-full max-w-xl overflow-hidden

           rounded-[28px]

           bg-gradient-to-br
           from-white
           via-slate-50
           to-slate-100

           border border-white/60
           {{ $color['border'] }}

           shadow-[0_15px_50px_rgba(0,0,0,0.08)]

           hover:shadow-[0_25px_70px_rgba(0,0,0,0.14)]
           hover:-translate-y-1

           transition-all duration-500">

    <!-- PREMIUM BACK GLOW -->
    <div
        class="absolute inset-0 opacity-0 group-hover:opacity-100
               transition duration-700 pointer-events-none">

        <div
            class="absolute -top-24 -right-20 w-72 h-72
                   rounded-full blur-3xl opacity-10
                   {{ $color['bg'] }}">
        </div>

        <div
            class="absolute bottom-0 left-0 w-52 h-52
                   rounded-full blur-3xl opacity-10
                   {{ $color['bg'] }}">
        </div>

    </div>

    <!-- TOP BAR -->
    <div class="relative h-2 overflow-hidden rounded-t-[28px]">

        <div
            class="absolute inset-0 bg-gradient-to-r {{ $color['bg'] }}">
        </div>

        <div
            class="absolute inset-0
                   bg-gradient-to-r
                   from-white/30
                   via-white/5
                   to-transparent">
        </div>

        <div
            class="absolute -top-2 left-0 w-40 h-8
                   bg-white/30 blur-xl rotate-6 animate-pulse">
        </div>

    </div>

    <!-- HERO IMAGE -->


        <div class="relative aspect-[16/6] overflow-hidden">

            <!-- IMAGE promotion -->
            <img
                src="{{ asset('images/promotions/promotion' . $promo['year'] . '.jpg') }}"
                onerror="this.src='{{ asset('images/promotions/default.jpg') }}'"

                alt="{{ $promo['name'] }}"

                class="w-full h-full object-cover
                    transition duration-700
                    group-hover:scale-[1.02]">

            <!-- DARK OVERLAY -->
            <div
                class="absolute inset-0
                    bg-gradient-to-t
                    from-black/70
                    via-black/20
                    to-transparent">
            </div>

            <!-- COLOR OVERLAY -->
            <div
                class="absolute inset-0
                    bg-gradient-to-br
                    {{ $color['bg'] }}
                    opacity-20">
            </div>

            <!-- CONTENT -->
            <div
                class="absolute inset-x-0 bottom-0
                    p-4 md:p-5 text-white">

                <div
                    class="inline-flex items-center gap-2
                        px-3 py-1 mb-2

                        rounded-full

                        bg-white/15
                        backdrop-blur-md
                        border border-white/20

                        text-[10px]
                        font-semibold
                        tracking-wide">

                    ✨ Promotion {{ $promo['year'] }}

                </div>

                <h2
                    class="text-2xl md:text-3xl
                        font-black tracking-tight">

                    🎓 {{ $promo['name'] }}

                </h2>

                @if(!empty($promo['stand_for']))

                    <p
                        class="mt-1 text-sm md:text-base
                        text-white/90
                        max-w-md
                        leading-relaxed
                        line-clamp-2">

                        {{ $promo['stand_for'] }}

                    </p>

                @endif

            </div>

        </div>



    <!-- CONTENT -->
    <div
        class="relative p-4 md:p-5

               bg-gradient-to-br
               from-white/95
               via-white/90
               to-slate-100/70

               backdrop-blur-xl">

        <!-- HEADER -->
        <div class="flex items-start justify-between gap-4 mb-5">

            <div>

                <div
                    class="inline-flex items-center gap-2
                           px-3 py-1 mb-2

                           rounded-full

                           bg-white/80
                           border border-white/60

                           text-[10px]
                           font-semibold
                           tracking-wide
                           text-gray-500">

                    ✨ Promotion {{ $promo['year'] }}

                </div>



            </div>
            <!--
            <div
                class="px-4 py-2 rounded-2xl

                       text-[10px]
                       font-bold
                       whitespace-nowrap

                       shadow-sm

                       {{ $color['badge'] }}">

                {{ $totalGraduates }} diplômé(s)

            </div>
            -->

        </div>



        <!-- DEPARTMENTS
        @if(!empty($departments))

            <div class="space-y-4">


                <div class="flex items-center justify-between">

                    <h3
                        class="text-sm font-black uppercase tracking-wide text-gray-700">

                        Départements

                    </h3>

                    <div
                        class="px-2.5 py-1 rounded-full
                               bg-white/70
                               border border-white/60
                               text-[10px] font-bold text-gray-500">

                        {{ count($departments) }}

                    </div>

                </div>

                @foreach($departments as $department)

                    @php
                        $graduates = $department['graduates'] ?? [];

                        $groupedParcours = collect($graduates)
                            ->groupBy('parcours');
                    @endphp


                    <div
                        x-data="{ open: false }"

                        class="overflow-hidden rounded-2xl

                               border border-white/60

                               bg-gradient-to-br
                               from-white
                               to-slate-50

                               shadow-sm

                               hover:shadow-md

                               transition duration-300">


                        <button
                            type="button"
                            @click="open = !open"

                            class="w-full px-5 py-4

                                   flex items-center justify-between

                                   hover:bg-white/70

                                   transition duration-300">

                            <div class="text-left">

                                <div
                                    class="font-bold text-gray-800">

                                    {{ $department['name'] }}

                                </div>

                                <div
                                    class="text-xs text-gray-500 mt-1">

                                    {{ count($graduates) }} diplômé(s)

                                </div>

                            </div>

                            <div
                                class="w-9 h-9 rounded-xl

                                       flex items-center justify-center

                                       text-sm font-bold

                                       shadow-sm

                                       {{ $color['badge'] }}

                                       transition duration-300"

                                :class="{ 'rotate-180': open }">

                                ↓

                            </div>

                        </button>


                        <div
                            x-show="open"
                            x-transition

                            class="px-4 pb-4

                                   border-t border-white/50

                                   bg-gradient-to-br
                                   from-slate-100/80
                                   via-white
                                   to-slate-50">

                            <div class="space-y-3 pt-4">

                                @foreach($groupedParcours as $parcours => $students)


                                    <div
                                        x-data="{ parcoursOpen: false }"

                                        class="overflow-hidden rounded-2xl

                                               border border-white/60

                                               bg-gradient-to-br
                                               from-white
                                               to-{{ str_replace('from-', '', explode(' ', $color['bg'])[0]) }}/[0.04]

                                               shadow-sm

                                               hover:shadow-md

                                               transition duration-300">


                                        <button
                                            type="button"
                                            @click="parcoursOpen = !parcoursOpen"

                                            class="w-full px-4 py-3

                                                   flex items-center justify-between

                                                   hover:bg-white/60

                                                   transition duration-300">

                                            <div class="flex items-center gap-3">

                                                <div
                                                    class="w-2.5 h-2.5 rounded-full
                                                           bg-gradient-to-r {{ $color['bg'] }}">
                                                </div>

                                                <div
                                                    class="font-semibold text-sm text-gray-800">

                                                    {{ $parcours }}

                                                </div>

                                                <div
                                                    class="text-[10px] text-gray-500">

                                                    ({{ count($students) }})

                                                </div>

                                            </div>

                                            <div
                                                class="w-8 h-8 rounded-xl

                                                       flex items-center justify-center

                                                       text-xs font-bold

                                                       {{ $color['badge'] }}

                                                       transition duration-300"

                                                :class="{ 'rotate-180': parcoursOpen }">

                                                ↓

                                            </div>

                                        </button>


                                        <div
                                            x-show="parcoursOpen"
                                            x-transition

                                            class="px-3 pb-3

                                                   border-t border-white/50

                                                   bg-gradient-to-br
                                                   from-slate-50
                                                   to-white">

                                            <div class="space-y-3 pt-3">

                                                @foreach($students as $student)


                                                    <div
                                                        class="group/student relative

                                                               rounded-2xl

                                                               border border-white/70

                                                               bg-gradient-to-br
                                                               from-white
                                                               to-slate-50/80

                                                               p-3

                                                               shadow-sm

                                                               hover:shadow-md
                                                               hover:-translate-y-[2px]

                                                               transition-all duration-300">

                                                        <div
                                                            class="font-bold text-sm
                                                                   text-gray-800 mb-2">


                                                            {{ $student['first_name'] }}
                                                            {{ $student['last_name'] }}

                                                        </div>

                                                        <div
                                                            class="text-xs leading-relaxed
                                                                text-gray-600
                                                                line-clamp-2">

                                                            <span
                                                                class="font-bold text-gray-700">

                                                                Mémoire :

                                                            </span>

                                                            {{ $student['memory_title'] }}


                                                        </div>

                                                    </div>

                                                @endforeach

                                            </div>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @endif
        -->

    </div>

</div>

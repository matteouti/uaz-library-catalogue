@extends('layouts.app')

@section('title', __('text.hour'))

@section('content')

<div class="max-w-6xl mx-auto px-4 py-2">

    <!-- HEADER -->
    <div class="text-center mb-4">

        <h1 class="text-3xl md:text-4xl font-bold text-slate-800">
            {{ __('text.hour') }}
        </h1>

        <p class="mt-2 text-gray-600 max-w-2xl mx-auto">
            {{ __('text.hour_text') }}
        </p>

    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        <!-- OUVERTURE -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden animate-card hover:scale-[1.02] transition-all duration-500">

            <div class="bg-blue-600 text-white px-6 py-5">
                <h2 class="text-2xl font-bold">
                    📚 {{ __('text.hour_desc') }}
                </h2>
            </div>

            <div class="p-6">

                <div class="space-y-4 text-sm">

                    <div class="flex justify-between items-center border-b pb-4">
                        <span class="font-semibold">Dimanche</span>
                        <span>08:00 - 12:00 | 14:00 - 17:30</span>
                    </div>

                    <div class="flex justify-between items-center border-b pb-4">
                        <span class="font-semibold">Lundi</span>
                        <span>09:30 - 11:00 | 13:00 - 18:30</span>
                    </div>

                    <div class="flex justify-between items-center border-b pb-4">
                        <span class="font-semibold">Mardi - Jeudi</span>
                        <span>08:00 - 18:30</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="font-semibold">Vendredi</span>
                        <span>08:00 - 12:00</span>
                    </div>

                </div>

            </div>

        </div>

        <!-- PRET -->
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden animate-card hover:scale-[1.02] transition-all duration-500">

            <div class="bg-emerald-600 text-white px-5 py-4">
                <h2 class="text-2xl font-bold">
                    🔄 {{ __('text.loan_and_renewal') }}
                </h2>
            </div>

            <div class="p-6">

                <div class="space-y-5">

                    <div class="flex justify-between items-center border-b pb-4">
                        <span class="font-semibold">Dimanche</span>

                        <span class="text-red-600 font-medium">
                            Aucun service
                        </span>
                    </div>

                    <div class="flex justify-between items-center border-b pb-4">
                        <span class="font-semibold">Lundi</span>
                        <span>09:30 - 10:45 | 13:30 - 17:15</span>
                    </div>

                    <div class="flex justify-between items-center border-b pb-4">
                        <span class="font-semibold">Mardi - Jeudi</span>
                        <span>08:00 - 11:45 | 13:30 - 17:15</span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="font-semibold">Vendredi</span>
                        <span>08:00 - 11:45</span>
                    </div>

                </div>

            </div>

        </div>
        <!-- NOTE -->
        <div class="bg-amber-50 border border-amber-200 rounded-3xl overflow-hidden animate-card hover:scale-[1.02] transition-all duration-500">

            <div class="bg-amber-500 text-white px-6 py-5">
                <h2 class="text-xl font-bold">
                    ℹ️ Information
                </h2>
            </div>

            <div class="p-6">
                <p class="text-gray-700 leading-relaxed text-sm">
                    {{ __('text.information1') }}

                    <br><br>

                    {{ __('text.information2') }}
                </p>

                <div class="mt-4 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg">
                    <p class="text-red-700 font-semibold text-sm">
                        {{ __('text.information4') }}
                    </p>
                </div>
            </div>

        </div>

    </div>



    <!-- CONTACT -->
    <div class="mt-6 text-center bg-slate-900 text-white rounded-3xl p-6 animate-card hover:scale-[1.02] transition-all duration-500">


        <p class="text-slate-300 text-sm mb-3">
            {{ __('text.information3') }}
        </p>

        <p class="text-lg font-semibold text-yellow-300">
            library.dir@zurcher.edu.mg
        </p>

    </div>

</div>

@endsection

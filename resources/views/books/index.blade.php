@extends('layouts.app')

@section('title', __('text.catalog_book_title'))

@section('content')


<div class="max-w-7xl mx-auto px-4 py-6">

    <!-- ===================== -->
    <!-- HEADER -->
    <!-- ===================== -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                📚 {{ __('text.documentary_catalog') }}
            </h1>

            @if($search)
                <p class="text-gray-500 mt-2 text-sm">
                    Résultat pour :
                    <span class="font-semibold text-blue-600">
                        "{{ $search }}"
                    </span>
                </p>
            @endif
        </div>

        <!-- SEARCH -->
        <form action="/books" method="GET" id="searchForm" class="w-full lg:w-auto">

            <div class="flex items-center bg-white rounded-2xl shadow border overflow-hidden">

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="🔍 {{ __('text.search_book') }}"
                    class="px-4 py-3 w-full lg:w-96 outline-none text-sm"
                >

                <button
                    type="submit"
                    id="searchBtn"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 text-sm flex items-center gap-2 min-w-[140px] justify-center transition"
                >
                    <span id="searchText">{{ __('text.search') }}</span>

                    <svg id="searchSpinner"
                         class="hidden animate-spin h-4 w-4 text-white"
                         viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    </svg>
                </button>

            </div>

        </form>

    </div>

    <!-- ===================== -->
    <!-- RESULTS -->
    <!-- ===================== -->

    @if($books->count())

        <div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">

            @forelse($books as $book)

                @php
                    $isBook = $book->exemplaires->count() > 0;
                    $isJournal = $book->exemplaires->count() == 0 && $book->authors->count() == 0 && empty($book->index_n_gen);
                @endphp

                <!-- ROW -->
                <div onclick="toggleRow(event, {{ $book->notice_id }})"
                    class="border-b hover:bg-gray-100 transition cursor-pointer">

                    <div class="flex items-center justify-between px-4 py-3 group">

                        <!-- LEFT -->
                        <div class="flex items-center gap-3 flex-1 min-w-0">

                            <!-- BUTTON -->
                            <button
                                onclick="toggleRow(event, {{ $book->notice_id }})"
                                class="text-gray-400 hover:text-blue-600 transition text-lg"
                            >
                                <span id="icon-{{ $book->notice_id }}">➕</span>
                            </button>

                            <div class="min-w-0">
                                <p class="font-semibold text-sm text-gray-900 truncate">
                                    {{ $book->tit1 }}
                                </p>

                                <p class="text-xs text-gray-600 truncate">
                                    {{ $book->authors->pluck('author_name')->join(', ') }} ,
                                    {{ $book->authors->pluck('author_rejete')->join(', ') }}
                                </p>
                            </div>

                        </div>

                        <!-- RIGHT -->
                        <div class="flex items-center gap-3 text-xs">

                            @if($isBook)
                                <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded">📘</span>
                            @elseif($isJournal)
                                <span class="bg-red-100 text-red-700 px-2 py-0.5 rounded">📰</span>
                            @else
                                <span class="bg-amber-100 text-amber-700 px-2 py-0.5 rounded">📄</span>
                            @endif

                            @if($book->year)
                                <span class="bg-gray-200 px-2 py-0.5 rounded">
                                    {{ $book->year }}
                                </span>
                            @endif

                        </div>

                    </div>

                    <!-- EXPAND -->
                    <div id="row-{{ $book->notice_id }}"
                         class="hidden px-6 py-4 bg-gray-100 border-t border-gray-200 space-y-4 transition-all duration-300">

                        <!-- EXEMPLAIRES -->
                        @if($book->exemplaires->count())

                            <div>
                                <p class="text-xs font-bold text-gray-700 mb-2 uppercase">
                                    📚 Exemplaires
                                </p>

                                <!-- HEADER TABLE -->
                                <div class="grid grid-cols-2 text-[11px] font-semibold text-gray-600 bg-gray-200 px-2 py-1 rounded">
                                    <span>📌 Cote</span>
                                    <span>🏛️ Section</span>
                                </div>

                                <!-- DATA -->
                                <div class="divide-y mt-1">

                                    @foreach($book->exemplaires as $ex)
                                        <div class="grid grid-cols-2 text-xs px-2 py-2 bg-white hover:bg-blue-50 transition">

                                            <span class="font-semibold text-blue-700">
                                                {{ $ex->expl_cote }}
                                            </span>

                                            <span class="text-gray-600">
                                                {{ $ex->section->section_libelle ?? '—' }}
                                            </span>

                                        </div>
                                    @endforeach

                                </div>

                            </div>

                        @endif

                        <!-- JOURNAL -->
                        @if($isJournal)
                            <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-sm text-red-700">
                                📰 Document journal / périodique
                            </div>
                        @endif

                        <!-- INFOS -->
                        <div class="text-xs text-gray-700 space-y-1">

                            @if($book->npages)
                                <p>📑 {{ $book->npages }} pages</p>
                            @endif

                            @if(!$isBook && $book->index_n_gen)
                                <p>📚 {{ $book->index_n_gen }}</p>
                            @endif

                        </div>

                        <!-- CONTENU {{ Str::limit($book->n_contenu, 300) }} -->
                        @if($book->n_contenu)
                            <div class="bg-white border rounded p-3">
                                <p class="text-xs font-bold text-gray-700 mb-1">📖 Contenu</p>
                                <p class="text-xs text-gray-700 whitespace-pre-wrap">
                                    {{ $book->n_contenu }}
                                </p>
                            </div>
                        @endif

                    </div>

                </div>

            @empty
                <p class="text-center py-6 text-gray-500">
                    Aucun document trouvé
                </p>
            @endforelse

        </div>

        <!-- PAGINATION -->
        <div class="mt-6">
            {{ $books->links() }}
        </div>

    @else

        <!-- EMPTY -->
        <div class="bg-white rounded-2xl shadow p-10 text-center border">

            <div class="text-5xl mb-3">📚</div>

            <h2 class="text-xl font-bold text-gray-700">
                Aucun document trouvé
            </h2>

            <p class="text-gray-500 text-sm mt-2">
                Essayez un autre mot-clé
            </p>

        </div>

    @endif


</div>

<!-- ===================== -->
<!-- SCRIPT -->
<!-- ===================== -->
<script>

const form = document.getElementById('searchForm');
const spinner = document.getElementById('searchSpinner');
const text = document.getElementById('searchText');
const searchBtn = document.getElementById('searchBtn');

if (form) {
    form.addEventListener('submit', () => {
        spinner.classList.remove('hidden');
        text.innerText = 'Chargement...';
        searchBtn.disabled = true;
    });
}

// 🔥 GLOBAL FUNCTION (IMPORTANT)
window.toggleRow = function (e, id) {

    e.stopPropagation();

    const row = document.getElementById('row-' + id);
    const icon = document.getElementById('icon-' + id);

    if (!row) return;

    const isHidden = row.classList.contains('hidden');

    row.classList.toggle('hidden');

    icon.textContent = isHidden ? '➖' : '➕';
}

</script>

@endsection

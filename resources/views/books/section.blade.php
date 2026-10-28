@extends('layouts.app')

@section('title',  __('text.catalog_by_seaction_title'))

@section('content')


      <!-- <div class="max-w-7xl mx-auto px-6 py-6 grid lg:grid-cols-4 gap-6"> -->
<div class="w-full max-w-[1800px] mx-auto px-4 lg:px-6 py-6">

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 items-start">

        <!-- ===================== -->
        <!-- SIDEBAR SECTIONS -->
        <!-- ===================== -->
        <div class="hidden lg:block lg:col-span-1 self-stretch">

            <div class="bg-white rounded-2xl shadow p-4
            sticky top-24
            max-h-[calc(100vh-7rem)]
            flex flex-col">
                <h3 class="text-sm font-semibold text-gray-500 mb-4 uppercase tracking-wide">
                    📂 {{ __('text.sections') }}
                </h3>

                <div class="space-y-2 overflow-y-auto overflow-x-hidden pr-2 flex-1 min-h-0">
                    @php
                        $sortedSections = $sections->sortByDesc(fn($s) => $s->idsection == $currentSection);
                    @endphp
                    @foreach($sortedSections  as $section)

                        @if($section->total > 0)
                            <a href="{{ route('books.bySection', ['section' => $section->idsection]) }}"
                                class="flex justify-between items-center px-3 py-2 rounded-lg text-sm transition-all

                                {{ $currentSection == $section->idsection
                                        ? 'bg-blue-600 text-white shadow border-l-4 border-blue-800'
                                        : 'text-gray-700 hover:bg-blue-50 hover:text-blue-600' }}">

                                    <span class="truncate">
                                        {{ $section->section_libelle }}
                                    </span>

                                    <span class="text-xs px-2 py-0.5 rounded-full
                                        {{ $currentSection == $section->idsection
                                            ? 'bg-white/20 text-white'
                                            : 'bg-gray-100 text-gray-600' }}">

                                        {{ $section->total }}

                                    </span>

                            </a>
                        @endif



                    @endforeach

                </div>

            </div>

        </div>



        <!-- ===================== -->
        <!-- CONTENT -->
        <!-- ===================== -->
        <div class="lg:col-span-3 min-w-0 space-y-4">

            <!-- Mobile uniquement -->
            <div class="lg:hidden">

                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    📂 {{ __('text.sections') }}
                </label>

                <select
                    onchange="if(this.value) window.location.href=this.value"
                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-sm focus:ring-2 focus:ring-blue-500">

                    @foreach($sections->where('total', '>', 0) as $section)
                        <option
                            value="{{ route('books.bySection', ['section' => $section->idsection]) }}"
                            {{ $currentSection == $section->idsection ? 'selected' : '' }}>

                            {{ $section->section_libelle }} ({{ $section->total }})

                        </option>
                    @endforeach

                </select>

            </div>

            <!-- HEADER -->
            <div class="sticky top-16 z-40
            bg-white/95 backdrop-blur-md
            border-b border-gray-200
            rounded-b-2xl
            px-3 py-3
            text-center space-y-2
            shadow-sm">

                <h1 class="text-3xl font-bold text-gray-800">
                    📚 {{ __('text.catalog_by_section') }}
                </h1>

                <p class="text-gray-500 text-sm">
                    {{ __('text.quickly_search') }}
                </p>

                <!-- SEARCH -->
                <div class="flex justify-center">

                    <div class="w-full max-w-2xl relative">

                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            🔍
                        </span>

                        <input
                            type="text"
                            id="liveSearch"
                            value="{{ $search }}"
                            placeholder="{{ __('text.search_book') }}"
                            autocomplete="off"
                            class="w-full pl-10 pr-12 py-2.5 rounded-xl border border-gray-200
                                bg-white shadow-sm focus:ring-2 focus:ring-blue-500 outline-none"
                        />

                        <!-- Suggestions -->
                        <div id="suggestions"
                            class="absolute w-full bg-white border mt-2 rounded-2xl shadow-lg hidden z-50 max-h-60 overflow-y-auto">
                        </div>

                        <!-- Loader -->
                        <span id="loader" class="absolute right-4 top-1/2 -translate-y-1/2 hidden">
                            <svg class="animate-spin h-5 w-5 text-blue-600" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            </svg>
                        </span>

                    </div>

                </div>

            </div>


            <!-- LIVRES -->
            <div id="booksContainer" class=" transition-opacity duration-200">
                @include('books.partials.books-list')
            </div>

            <!-- PAGINATION -->
            <div id="paginationContainer">
                {{ $books->links() }}
            </div>

        </div>
    </div>
</div>

<!-- ===================== -->
<!-- SCRIPT -->
<!-- ===================== -->
<script>
let searchTimer;
let autoTimer;

const input = document.getElementById('liveSearch');
const loader = document.getElementById('loader');
const booksContainer = document.getElementById('booksContainer');
const suggestions = document.getElementById('suggestions');

function highlight(text, query) {
    if (!query) return text;

    const regex = new RegExp(`(${query})`, 'gi');
    return text.replace(regex, '<span class="bg-yellow-200 font-semibold">$1</span>');
}

input.addEventListener('keyup', function () {

    const query = this.value;

    // 🔍 LIVE SEARCH
    clearTimeout(searchTimer);

    searchTimer = setTimeout(() => {

        loader.classList.remove('hidden');
        booksContainer.style.opacity = "0.5";

        fetch(`{{ route('books.bySection') }}?section={{ $currentSection }}&search=${encodeURIComponent(query)}`)
            .then(res => res.text())
            .then(html => {

                const doc = new DOMParser().parseFromString(html, 'text/html');

                booksContainer.innerHTML =
                    doc.querySelector('#booksContainer').innerHTML;

                document.getElementById('paginationContainer').innerHTML =
                    doc.querySelector('#paginationContainer').innerHTML;

            })
            .finally(() => {
                loader.classList.add('hidden');
                booksContainer.style.opacity = "1";
            });

    }, 400);

    // ⚡ AUTOCOMPLETE
    clearTimeout(autoTimer);

    autoTimer = setTimeout(() => {

        if (query.length < 2) {
            suggestions.classList.add('hidden');
            return;
        }

        fetch(`{{ route('books.autocomplete') }}?q=${encodeURIComponent(query)}&section={{ $currentSection }}`)
            .then(res => res.json())
            .then(data => {

                suggestions.innerHTML = '';

                if (!data.length) {
                    suggestions.classList.add('hidden');
                    return;
                }

                data.forEach(item => {

                    const div = document.createElement('div');

                    div.className = "px-4 py-3 hover:bg-blue-50 cursor-pointer border-b last:border-none";

                    let authors = '';
                    if (item.authors && item.authors.length) {
                        authors = item.authors.map(a => a.author_name).join(', ');
                    }

                    const title = highlight(item.tit1, query);

                    div.innerHTML = `
                        <div class="text-sm font-semibold text-gray-800">
                            ${title}
                        </div>

                        ${authors ? `
                            <div class="text-xs text-gray-500 mt-1">
                                ✍️ ${highlight(authors, query)}
                            </div>
                        ` : ''}
                    `;

                    div.onclick = () => {
                        input.value = item.tit1;
                        suggestions.classList.add('hidden');
                        input.dispatchEvent(new Event('keyup'));
                    };

                    suggestions.appendChild(div);
                });

                suggestions.classList.remove('hidden');

            });

    }, 250);

});

// fermer suggestions
document.addEventListener('click', (e) => {
    if (!suggestions.contains(e.target) && e.target !== input) {
        suggestions.classList.add('hidden');
    }
});

// focus effect
input.addEventListener('focus', () => input.classList.add('shadow-md'));
input.addEventListener('blur', () => input.classList.remove('shadow-md'));


function openModal(id) {

    const modal = document.getElementById(id);
    if (!modal) return;

    const box = modal.querySelector('div');

    modal.classList.remove('hidden');
    modal.classList.add('flex');

    setTimeout(() => {
        modal.classList.remove('opacity-0', 'bg-black/0');
        modal.classList.add('opacity-100', 'bg-black/60');

        box.classList.remove('scale-95', 'translate-y-4', 'opacity-0');
        box.classList.add('scale-100', 'translate-y-0', 'opacity-100');
    }, 10);

    document.body.classList.add('overflow-hidden');
}

function closeModal(id) {

    const modal = document.getElementById(id);
    if (!modal) return;

    const box = modal.querySelector('div');

    modal.classList.add('opacity-0', 'bg-black/0');
    modal.classList.remove('opacity-100', 'bg-black/60');

    box.classList.add('scale-95', 'translate-y-4', 'opacity-0');
    box.classList.remove('scale-100', 'translate-y-0', 'opacity-100');

    setTimeout(() => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }, 300);

    document.body.classList.remove('overflow-hidden');
}

// ESC close
document.addEventListener('keydown', function(e) {
    if (e.key === "Escape") {
        document.querySelectorAll('[id^="modal-"]').forEach(modal => {
            closeModal(modal.id);
        });
    }
});

// click outside
document.addEventListener('click', function(e) {
    document.querySelectorAll('[id^="modal-"]').forEach(modal => {
        if (e.target === modal) {
            closeModal(modal.id);
        }
    });
});
</script>

<style>
#suggestions div:hover {
    transform: translateX(3px);
    transition: 0.2s;
}
@media (min-width: 1024px) {
    .lg\:hidden {
        display: none;
    }
}
</style>

@endsection

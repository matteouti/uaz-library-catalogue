<div class="bg-white rounded-2xl shadow border border-gray-200 overflow-hidden">

@forelse($books as $book)

    <!-- ROW -->
    <div onclick="toggleRow({{ $book->notice_id }})"
         class="cursor-pointer border-b hover:bg-gray-100 transition">

        <div class="flex items-center justify-between px-4 py-3 group">

            <div class="flex items-center gap-3 flex-1 min-w-0">

                <span class="text-gray-400 group-hover:text-blue-600">➕</span>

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

            <div class="flex items-center gap-3 text-xs text-gray-500">
                <span class="bg-gray-200 px-2 py-0.5 rounded">
                    {{ $book->year }}
                </span>
            </div>

        </div>

        <!-- 🔽 EXPAND -->
        <div id="row-{{ $book->notice_id }}"
             class="hidden px-6 py-4 bg-gray-100 border-t border-gray-200">

            <!-- EXEMPLAIRES -->
            @if($book->exemplaires->count())
                <div class="mb-4">

                    <p class="text-xs font-bold text-gray-700 mb-2 uppercase tracking-wide">
                        📚 Exemplaires
                    </p>

                    <!-- HEADER -->
                    <div class="grid grid-cols-2 text-[11px] font-semibold text-gray-600 bg-gray-200 px-2 py-1 rounded">
                        <span>📌 Cote</span>
                        <span>🏛️ Section</span>
                    </div>

                    <!-- DATA -->
                    <div class="divide-y divide-gray-200 mt-1">

                        @foreach($book->exemplaires as $ex)
                            <div class="grid grid-cols-2 text-xs text-gray-800 px-2 py-2 bg-white hover:bg-blue-50 transition">

                                <!-- COTE -->
                                <span class="font-semibold text-blue-700">
                                    {{ $ex->expl_cote }}
                                </span>

                                <!-- SECTION -->
                                <span class="text-gray-600">
                                    {{ $ex->section->section_libelle ?? '—' }}
                                </span>

                            </div>
                        @endforeach

                    </div>

                </div>
            @endif

            <!-- CONTENU -->
            @if($book->n_contenu)
                <div class="bg-white border border-gray-200 rounded-lg p-3">

                    <p class="text-xs font-bold text-gray-700 mb-1">
                        📖 Contenu
                    </p>

                    <p class="text-xs text-gray-700 whitespace-pre-wrap leading-relaxed">
                        {{ $book->n_contenu }}
                    </p>

                </div>
            @endif
()
        </div>

    </div>

@empty
    <p class="text-center py-6 text-gray-500">Aucun livre</p>
@endforelse

</div>
<script>
function toggleRow(id) {
    const row = document.getElementById('row-' + id);

    if (!row) return;

    row.classList.toggle('hidden');
}
</script>

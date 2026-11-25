
@extends('layouts.app')

@section('title', __('Livres par cours'))

@section('content')

<div class="mx-auto max-w-7xl space-y-6 p-4 lg:p-6">

    {{-- EN-TÊTE --}}
    <header class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                Livres par cours
            </h2>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Recherchez et consultez les livres correspondant aux cours.
            </p>
        </div>
    </header>

    {{-- FILTRES --}}
    <section class="grid grid-cols-1 gap-5 rounded-2xl border border-gray-200
                    bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800
                    md:grid-cols-2">

        <div>
            <label for="departementSelect"
                   class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Département
            </label>

            <select id="departementSelect"
                    disabled
                    class="w-full rounded-xl border border-gray-300 bg-white p-3
                           text-sm text-gray-800 outline-none transition
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                           disabled:cursor-not-allowed disabled:opacity-50
                           dark:border-gray-600 dark:bg-gray-700 dark:text-white">

                <option value="">Chargement des départements...</option>
            </select>
        </div>

        <div>
            <label for="searchMode"
                   class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Mode de recherche
            </label>

            <select id="searchMode"
                    class="w-full rounded-xl border border-gray-300 bg-white p-3
                           text-sm text-gray-800 outline-none transition
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                           dark:border-gray-600 dark:bg-gray-700 dark:text-white">

                <option value="single">Un seul cours</option>
                <option value="multiple">Plusieurs cours</option>
            </select>
        </div>

        {{-- COURS SIMPLE --}}
        <div id="singleCourseContainer" class="md:col-span-2">

            <label for="courseSelect"
                   class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                Cours
            </label>

            <select id="courseSelect"
                    disabled
                    class="w-full rounded-xl border border-gray-300 bg-white p-3
                           text-sm text-gray-800 outline-none transition
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-100
                           disabled:cursor-not-allowed disabled:opacity-50
                           dark:border-gray-600 dark:bg-gray-700 dark:text-white">

                <option value="">Choisir un département d'abord</option>
            </select>

        </div>

        {{-- COURS MULTIPLES --}}
        <div id="multipleCourseContainer" class="hidden md:col-span-2">

            <div class="mb-2 flex flex-wrap items-center justify-between gap-2">

                <label class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                    Cours à rechercher
                </label>

                <button type="button"
                        id="toggleAllCourses"
                        disabled
                        class="text-sm font-semibold text-blue-600 hover:text-blue-800
                               disabled:cursor-not-allowed disabled:opacity-50">
                    Tout sélectionner
                </button>

            </div>

            <div id="coursesCheckboxContainer"
                 class="grid max-h-64 grid-cols-1 gap-2 overflow-y-auto rounded-xl
                        border border-gray-200 p-3 dark:border-gray-700 sm:grid-cols-2">

                <p class="text-sm text-gray-500">
                    Sélectionnez un département.
                </p>

            </div>

            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                <span id="selectedCoursesCount">0</span> cours sélectionné(s)
            </p>

        </div>

    </section>

    {{-- ACTIONS --}}
    <div class="flex flex-wrap gap-3">

        <button type="button"
                id="loadBooksButton"
                disabled
                class="inline-flex items-center gap-2 rounded-xl bg-blue-600
                       px-5 py-3 text-sm font-semibold text-white shadow-sm
                       transition hover:bg-blue-700
                       disabled:cursor-not-allowed disabled:opacity-50">

            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/>
            </svg>

            Afficher les livres
        </button>

        <button type="button"
                id="exportCsvButton"
                hidden
                class="rounded-xl bg-green-600 px-5 py-3 text-sm font-semibold
                       text-white transition hover:bg-green-700">
            Exporter CSV
        </button>

        <button type="button"
                id="exportPdfButton"
                hidden
                class="rounded-xl bg-red-600 px-5 py-3 text-sm font-semibold
                       text-white transition hover:bg-red-700">
            Télécharger PDF
        </button>

        <button type="button"
                id="resetButton"
                hidden
                class="rounded-xl border border-gray-300 px-5 py-3 text-sm
                       font-semibold text-gray-700 transition hover:bg-gray-50
                       dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700">
            Effacer les résultats
        </button>

    </div>

    {{-- CHARGEMENT --}}
    <div id="departmentLoading"
         class="hidden rounded-xl bg-gray-50 p-4 text-sm text-gray-600 dark:bg-gray-800 dark:text-gray-300">
        Chargement des départements...
    </div>

    <div id="booksLoading"
         class="hidden rounded-xl border border-blue-100 bg-blue-50 p-4
                text-sm text-blue-700 dark:border-blue-900 dark:bg-blue-900/20
                dark:text-blue-300">
        Recherche des livres en cours...
    </div>

    {{-- ERREUR --}}
    <div id="errorMessage"
         class="hidden rounded-xl border border-red-200 bg-red-50 p-4
                text-sm text-red-700 dark:border-red-900 dark:bg-red-900/20
                dark:text-red-300">
    </div>

    {{-- STATISTIQUES --}}
    <section id="statisticsContainer"
             class="hidden grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm
                    dark:border-gray-700 dark:bg-gray-800">

            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Cours recherchés
            </p>

            <p id="statCourses"
               class="mt-2 text-3xl font-bold text-gray-800 dark:text-white">
                0
            </p>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm
                    dark:border-gray-700 dark:bg-gray-800">

            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Livres trouvés
            </p>

            <p id="statBooks"
               class="mt-2 text-3xl font-bold text-blue-700 dark:text-blue-400">
                0
            </p>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm
                    dark:border-gray-700 dark:bg-gray-800">

            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Total des exemplaires
            </p>

            <p id="statCopies"
               class="mt-2 text-3xl font-bold text-blue-700 dark:text-blue-400">
                0
            </p>
        </div>

    </section>

    {{-- EXCLUSIONS --}}
    <section id="excludedContainer"
             class="hidden flex-col gap-3 rounded-xl border border-amber-200
                    bg-amber-50 p-4 sm:flex-row sm:items-center
                    sm:justify-between dark:border-amber-900 dark:bg-amber-900/20">

        <div>
            <p class="font-semibold text-amber-900 dark:text-amber-300">
                <span id="excludedCount">0</span> livre(s) exclu(s)
            </p>

            <p class="mt-1 text-sm text-amber-800 dark:text-amber-400">
                Ces livres ne seront pas inclus dans les exports.
            </p>
        </div>

        <button type="button"
                id="restoreBooksButton"
                class="shrink-0 rounded-lg border border-amber-300 bg-white
                       px-4 py-2 text-sm font-semibold text-amber-900
                       transition hover:bg-amber-100">
            Rétablir tous les livres
        </button>

    </section>

    {{-- RECHERCHE DANS LES RÉSULTATS --}}
    <section id="resultSearchContainer" class="hidden">

        <div class="relative max-w-lg">

            <input type="search"
                   id="resultSearch"
                   placeholder="Rechercher un cours, un titre, une cote..."
                   class="w-full rounded-xl border border-gray-300 bg-white
                          py-3 pl-11 pr-4 text-sm text-gray-800 outline-none
                          transition focus:border-blue-500 focus:ring-2
                          focus:ring-blue-100 dark:border-gray-600
                          dark:bg-gray-800 dark:text-white">

            <svg class="absolute left-4 top-3.5 h-4 w-4 text-gray-400"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2"
                      d="m21 21-4.35-4.35M19 11a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/>
            </svg>

        </div>

    </section>

    {{-- RÉSULTATS : UN TABLEAU PAR COURS --}}
    <div id="resultsContainer" class="space-y-6"></div>

</div>

@endsection

@push('scripts')

<style>
    .course-table th {
        white-space: nowrap;
    }

    .course-table tbody tr {
        transition: background-color .15s ease;
    }

    .course-table tbody tr:hover {
        background-color: rgba(59, 130, 246, .05);
    }

    @media print {
        body {
            background: white !important;
        }

        nav,
        header,
        #departementSelect,
        #searchMode,
        #singleCourseContainer,
        #multipleCourseContainer,
        #loadBooksButton,
        #exportCsvButton,
        #exportPdfButton,
        #resetButton,
        #departmentLoading,
        #booksLoading,
        #errorMessage,
        #excludedContainer,
        #resultSearchContainer,
        #statisticsContainer,
        [data-exclude-book] {
            display: none !important;
        }

        #resultsContainer {
            display: block !important;
        }

        #resultsContainer section {
            break-inside: avoid;
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            margin-bottom: 20px;
        }

        .course-table {
            width: 100% !important;
            font-size: 9px !important;
        }

        .course-table th,
        .course-table td {
            padding: 6px !important;
            color: #111 !important;
        }

        .course-table thead {
            display: table-header-group;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =====================================================
       ROUTES
    ===================================================== */

    const DEPARTMENTS_URL = @json(route('departements.allcours'));
    const SINGLE_BOOKS_URL = @json(route('courses.books', ['courseId' => '__ID__']));
    const MULTIPLE_BOOKS_URL = @json(route('courses.books.multiple'));

    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';

    /* =====================================================
       DOM
    ===================================================== */

    const departmentSelect = document.getElementById('departementSelect');
    const courseSelect = document.getElementById('courseSelect');
    const searchMode = document.getElementById('searchMode');

    const singleContainer = document.getElementById('singleCourseContainer');
    const multipleContainer = document.getElementById('multipleCourseContainer');

    const checkboxContainer = document.getElementById('coursesCheckboxContainer');
    const toggleAllButton = document.getElementById('toggleAllCourses');
    const selectedCount = document.getElementById('selectedCoursesCount');

    const loadButton = document.getElementById('loadBooksButton');
    const csvButton = document.getElementById('exportCsvButton');
    const pdfButton = document.getElementById('exportPdfButton');
    const resetButton = document.getElementById('resetButton');

    const departmentLoading = document.getElementById('departmentLoading');
    const booksLoading = document.getElementById('booksLoading');
    const errorMessage = document.getElementById('errorMessage');

    const statisticsContainer = document.getElementById('statisticsContainer');
    const resultsContainer = document.getElementById('resultsContainer');

    const excludedContainer = document.getElementById('excludedContainer');
    const excludedCount = document.getElementById('excludedCount');
    const restoreBooksButton = document.getElementById('restoreBooksButton');

    const resultSearchContainer = document.getElementById('resultSearchContainer');
    const resultSearch = document.getElementById('resultSearch');

    /* =====================================================
       ÉTAT
    ===================================================== */

    let departements = [];
    let courseResults = [];
    let excludedBookKeys = [];

    let loadingBooks = false;
    let hasSearched = false;
    let resultSearchTerm = '';

    /* =====================================================
       OUTILS
    ===================================================== */

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[char]);
    }

    function showError(message) {
        errorMessage.textContent = message;
        errorMessage.classList.remove('hidden');
    }

    function clearError() {
        errorMessage.textContent = '';
        errorMessage.classList.add('hidden');
    }

    function selectedDepartment() {
        return departements.find(
            department => Number(department.id) === Number(departmentSelect.value)
        );
    }

    function selectedCourseIds() {

        if (searchMode.value === 'single') {
            return courseSelect.value ? [Number(courseSelect.value)] : [];
        }

        return [...checkboxContainer.querySelectorAll('input[type="checkbox"]:checked')]
            .map(input => Number(input.value));
    }

    function getBookKey(courseId, noticeId) {
        return `${courseId}-${noticeId}`;
    }

    function getAllBooks() {
        return courseResults.flatMap(result =>
            (result.books || []).map(book => ({
                course: result.course || {},
                departement: result.departement || {},
                book
            }))
        );
    }

    /*
     * Une ligne par exemplaire.
     * Un livre sans exemplaire est également conservé.
     */
    function getVisibleRows(result) {

        const rows = [];
        const course = result.course || {};

        (result.books || []).forEach(book => {

            const key = getBookKey(course.id, book.notice_id);

            if (excludedBookKeys.includes(key)) {
                return;
            }

            const copies = book.exemplaires || [];

            if (!copies.length) {

                rows.push({
                    course,
                    departement: result.departement || {},
                    book,
                    copy: null,
                    key
                });

                return;
            }

            copies.forEach(copy => {
                rows.push({
                    course,
                    departement: result.departement || {},
                    book,
                    copy,
                    key
                });
            });

        });

        return rows;
    }

    function getAllVisibleRows() {
        return courseResults.flatMap(result => getVisibleRows(result));
    }

    function resetResults() {

        courseResults = [];
        excludedBookKeys = [];
        hasSearched = false;
        resultSearchTerm = '';

        resultSearch.value = '';

        statisticsContainer.classList.add('hidden');
        resultsContainer.innerHTML = '';

        resultSearchContainer.classList.add('hidden');

        csvButton.hidden = true;
        pdfButton.hidden = true;
        resetButton.hidden = true;

        excludedContainer.classList.add('hidden');

        clearError();
    }

    function updateSearchButton() {

        loadButton.disabled =
            !departmentSelect.value ||
            selectedCourseIds().length === 0 ||
            loadingBooks;
    }

    /* =====================================================
       CHARGEMENT DES DÉPARTEMENTS
    ===================================================== */

    async function loadDepartements() {

        departmentLoading.classList.remove('hidden');
        departmentSelect.disabled = true;

        try {

            const response = await fetch(DEPARTMENTS_URL, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`Erreur HTTP ${response.status}`);
            }

            const data = await response.json();

            departements = Array.isArray(data) ? data : [];

            departmentSelect.innerHTML =
                '<option value="">Choisir un département</option>';

            departements.forEach(department => {

                const option = document.createElement('option');

                option.value = department.id;

                option.textContent =
                    `${department.name} (${department.cours?.length ?? 0} cours)`;

                departmentSelect.appendChild(option);

            });

            if (!departements.length) {
                departmentSelect.innerHTML =
                    '<option value="">Aucun département disponible</option>';
            }

            departmentSelect.disabled = departements.length === 0;

        } catch (error) {

            console.error(error);
            showError('Impossible de charger les départements.');

        } finally {

            departmentLoading.classList.add('hidden');

        }
    }

    /* =====================================================
       CHANGEMENT DE DÉPARTEMENT
    ===================================================== */

    function onDepartmentChange() {

        const department = selectedDepartment();

        courseSelect.innerHTML =
            '<option value="">Choisir un cours</option>';

        checkboxContainer.innerHTML = '';

        if (department) {

            (department.cours || []).forEach(course => {

                const option = document.createElement('option');
                option.value = course.id;
                option.textContent = course.name;

                courseSelect.appendChild(option);

                const label = document.createElement('label');

                label.className =
                    'flex cursor-pointer items-start gap-2 rounded-lg p-2 transition hover:bg-gray-50 dark:hover:bg-gray-700';

                const checkbox = document.createElement('input');

                checkbox.type = 'checkbox';
                checkbox.value = course.id;
                checkbox.className = 'mt-1 rounded border-gray-300';

                const span = document.createElement('span');

                span.className = 'text-sm text-gray-700 dark:text-gray-200';
                span.textContent = course.name;

                label.append(checkbox, span);

                checkboxContainer.appendChild(label);

            });

        }

        courseSelect.disabled = !department;

        toggleAllButton.disabled =
            !department || !(department.cours || []).length;

        updateCourseSelection();
        resetResults();
    }

    /* =====================================================
       MODE SIMPLE / MULTIPLE
    ===================================================== */

    function updateSearchMode() {

        const multiple = searchMode.value === 'multiple';

        singleContainer.classList.toggle('hidden', multiple);
        multipleContainer.classList.toggle('hidden', !multiple);

        updateCourseSelection();
        resetResults();
    }

    /* =====================================================
       SÉLECTION DES COURS
    ===================================================== */

    function updateCourseSelection() {

        const count = selectedCourseIds().length;

        selectedCount.textContent = count;

        const checkboxes = [
            ...checkboxContainer.querySelectorAll('input[type="checkbox"]')
        ];

        const allSelected =
            checkboxes.length > 0 &&
            checkboxes.every(input => input.checked);

        toggleAllButton.textContent = allSelected
            ? 'Tout désélectionner'
            : 'Tout sélectionner';

        updateSearchButton();
    }

    function toggleAllCourses() {

        const checkboxes = [
            ...checkboxContainer.querySelectorAll('input[type="checkbox"]')
        ];

        const allSelected =
            checkboxes.length > 0 &&
            checkboxes.every(input => input.checked);

        checkboxes.forEach(input => {
            input.checked = !allSelected;
        });

        updateCourseSelection();
        resetResults();
    }

    /* =====================================================
       ERREURS API
    ===================================================== */

    async function getResponseError(response) {

        try {

            const data = await response.json();

            if (data.errors) {
                return Object.values(data.errors).flat().join(' ');
            }

            return data.message || `Erreur HTTP ${response.status}`;

        } catch {
            return `Erreur HTTP ${response.status}`;
        }
    }

    /* =====================================================
       RECHERCHE DES LIVRES
    ===================================================== */

    async function loadBooks() {

        const courseIds = selectedCourseIds();

        if (!courseIds.length) {
            showError('Veuillez sélectionner au moins un cours.');
            return;
        }

        clearError();

        loadingBooks = true;
        loadButton.disabled = true;
        loadButton.textContent = 'Recherche en cours...';

        booksLoading.classList.remove('hidden');

        try {

            let results = [];

            if (searchMode.value === 'single') {

                const courseId = courseIds[0];

                const url = SINGLE_BOOKS_URL.replace('__ID__', courseId);

                const response = await fetch(`${url}?limit=50`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(await getResponseError(response));
                }

                const data = await response.json();

                results = [data];

            } else {

                const response = await fetch(MULTIPLE_BOOKS_URL, {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },

                    body: JSON.stringify({
                        course_ids: courseIds,
                        limit: 50
                    })

                });

                if (!response.ok) {
                    throw new Error(await getResponseError(response));
                }

                const data = await response.json();

                results = data.results || [];

            }

            courseResults = results;
            excludedBookKeys = [];
            hasSearched = true;

            renderResults();

        } catch (error) {

            console.error(error);

            showError(
                error.message || 'Une erreur est survenue pendant la recherche.'
            );

        } finally {

            loadingBooks = false;

            loadButton.textContent = 'Afficher les livres';

            booksLoading.classList.add('hidden');

            updateSearchButton();

        }
    }

    /* =====================================================
       STATISTIQUES
    ===================================================== */

    function updateStatistics() {

        const allRows = getAllVisibleRows();

        const uniqueBooks = new Set(
            allRows.map(row => row.key)
        );

        const totalCopies = allRows.filter(row => row.copy !== null).length;

        const coursesWithBooks = courseResults.filter(
            result => (result.books || []).length > 0
        ).length;

        document.getElementById('statCourses').textContent =
            courseResults.length;

        document.getElementById('statBooks').textContent =
            uniqueBooks.size;

        document.getElementById('statCopies').textContent =
            totalCopies;

        statisticsContainer.classList.remove('hidden');

        const totalExcluded = excludedBookKeys.length;

        excludedCount.textContent = totalExcluded;

        excludedContainer.classList.toggle(
            'hidden',
            totalExcluded === 0
        );

        if (totalExcluded > 0) {
            excludedContainer.classList.add('flex');
        }

        csvButton.hidden = allRows.length === 0;
        pdfButton.hidden = allRows.length === 0;
        resetButton.hidden = !hasSearched;
    }

    /* =====================================================
       TABLEAU D'UN COURS
    ===================================================== */

    function renderCourseTable(result) {

        const course = result.course || {};
        const books = result.books || [];

        const rows = getVisibleRows(result);

        const search = resultSearchTerm.trim().toLowerCase();

        const filteredRows = rows.filter(row => {

            const searchable = [

                row.course.name,
                row.book.tit1,
                row.book.tit4,
                row.book.year,
                row.book.notice_id,
                row.copy?.expl_cote,
                row.copy?.expl_cb,
                row.copy?.section_libelle,
                row.copy?.tdoc_libelle

            ].join(' ').toLowerCase();

            return searchable.includes(search);

        });

        const uniqueBooks = new Set(filteredRows.map(row => row.key)).size;

        const tableRows = filteredRows.map((row, index) => {

            const book = row.book;
            const copy = row.copy;

            return `

                <tr class="border-t border-gray-100 dark:border-gray-700">

                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-400">
                        ${index + 1}
                    </td>

                    <td class="min-w-[260px] px-4 py-3">

                        <p class="font-semibold text-gray-800 dark:text-gray-100">
                            ${escapeHtml(book.tit1 || 'Titre inconnu')}
                        </p>

                        ${book.tit4 ? `
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                ${escapeHtml(book.tit4)}
                            </p>
                        ` : ''}

                        <p class="mt-1 text-xs text-gray-400">
                            Notice : ${escapeHtml(book.notice_id || '-')}
                        </p>

                    </td>

                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                        ${escapeHtml(book.year || '-')}
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">

                        <span class="font-mono text-sm font-semibold text-gray-700 dark:text-gray-200">
                            ${escapeHtml(copy?.expl_cote || '-')}
                        </span>

                    </td>

                    <td class="whitespace-nowrap px-4 py-3">

                        <span class="font-mono text-xs text-gray-600 dark:text-gray-300">
                            ${escapeHtml(copy?.expl_cb || '-')}
                        </span>

                    </td>

                    <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-600 dark:text-gray-300">
                        ${escapeHtml(copy?.section_libelle || '-')}
                    </td>

                    <td class="whitespace-nowrap px-4 py-3">

                        <span class="rounded-md bg-gray-100 px-2.5 py-1
                                     text-xs font-medium text-gray-600
                                     dark:bg-gray-700 dark:text-gray-300">
                            ${escapeHtml(copy?.tdoc_libelle || '-')}
                        </span>

                    </td>

                    <td class="whitespace-nowrap px-4 py-3 text-center">

                        <button type="button"
                                data-exclude-book="${escapeHtml(row.key)}"
                                title="Exclure ce livre et tous ses exemplaires"
                                class="inline-flex items-center gap-1 rounded-lg
                                       border border-red-200 px-2.5 py-2
                                       text-xs font-semibold text-red-600
                                       transition hover:bg-red-50
                                       dark:border-red-900/50 dark:hover:bg-red-900/20">

                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
                            </svg>

                            Exclure
                        </button>

                    </td>

                </tr>

            `;

        }).join('');

        const section = document.createElement('section');

        section.className =
            'overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800';

        section.innerHTML = `

            {{-- En-tête du cours --}}
            <div class="flex flex-col gap-3 border-b border-gray-200
                        bg-gray-50 px-5 py-4 sm:flex-row sm:items-center
                        sm:justify-between dark:border-gray-700 dark:bg-gray-700/40">

                <div class="flex items-start gap-3">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center
                                rounded-xl bg-blue-100 text-blue-700
                                dark:bg-blue-900/40 dark:text-blue-300">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5
                                     S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18
                                     7.5 18s3.332.477 4.5 1.253m0-13
                                     C13.168 5.477 14.754 5 16.5 5
                                     S19.832 5.477 21 6.253v13
                                     C19.832 18.477 18.246 18 16.5 18
                                     s-3.332.477-4.5 1.253"/>
                        </svg>

                    </div>

                    <div>
                        <h3 class="font-bold text-gray-800 dark:text-white">
                            ${escapeHtml(course.name || 'Cours')}
                        </h3>

                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            ${books.length} livre(s) trouvé(s)
                        </p>
                    </div>

                </div>

                <div class="flex flex-wrap items-center gap-2">

                    <span class="rounded-full bg-blue-100 px-3 py-1.5
                                 text-xs font-semibold text-blue-700
                                 dark:bg-blue-900/40 dark:text-blue-300">

                        ${uniqueBooks} livre(s) affiché(s)

                    </span>

                    <span class="rounded-full bg-green-100 px-3 py-1.5
                                 text-xs font-semibold text-green-700
                                 dark:bg-green-900/40 dark:text-green-300">

                        ${filteredRows.filter(row => row.copy !== null).length} exemplaire(s)

                    </span>

                </div>

            </div>

            {{-- Tableau --}}
            <div class="overflow-x-auto">

                <table class="course-table min-w-full divide-y divide-gray-200 dark:divide-gray-700">

                    <thead class="bg-white dark:bg-gray-800">

                        <tr>

                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                #
                            </th>

                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                Titre du livre
                            </th>

                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                Année
                            </th>

                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                Cote
                            </th>

                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                Code-barres
                            </th>

                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                Section
                            </th>

                            <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                Type
                            </th>

                            <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider text-gray-500">
                                Action
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">

                        ${tableRows || `

                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center">

                                    <p class="font-medium text-gray-600 dark:text-gray-300">
                                        ${books.length ? 'Aucun résultat correspondant à la recherche.' : 'Aucun livre trouvé pour ce cours.'}
                                    </p>

                                </td>
                            </tr>

                        `}

                    </tbody>

                </table>

            </div>

            <div class="border-t border-gray-100 bg-gray-50 px-5 py-3
                        text-xs text-gray-500 dark:border-gray-700
                        dark:bg-gray-700/20 dark:text-gray-400">

                ${filteredRows.length} ligne(s) affichée(s) sur ${rows.length} ligne(s).

            </div>

        `;

        return section;
    }

    /* =====================================================
       AFFICHAGE GLOBAL
    ===================================================== */

    function renderResults() {

        resultsContainer.innerHTML = '';

        if (!courseResults.length) {

            resultsContainer.innerHTML = `
                <div class="rounded-2xl border border-gray-200 bg-white
                            p-10 text-center dark:border-gray-700 dark:bg-gray-800">

                    <p class="font-semibold text-gray-700 dark:text-gray-200">
                        Aucun résultat trouvé.
                    </p>

                    <p class="mt-2 text-sm text-gray-500">
                        Essayez avec un autre cours.
                    </p>

                </div>
            `;

            updateStatistics();

            return;
        }

        resultSearchContainer.classList.remove('hidden');

        courseResults.forEach(result => {
            resultsContainer.appendChild(renderCourseTable(result));
        });

        updateStatistics();
    }

    /* =====================================================
       EXCLURE UN LIVRE
    ===================================================== */

    resultsContainer.addEventListener('click', function (event) {

        const button = event.target.closest('[data-exclude-book]');

        if (!button) {
            return;
        }

        const key = button.dataset.excludeBook;

        if (!excludedBookKeys.includes(key)) {
            excludedBookKeys.push(key);
        }

        renderResults();
    });

    /* =====================================================
       RESTAURER LES LIVRES
    ===================================================== */

    function restoreBooks() {

        excludedBookKeys = [];

        renderResults();
    }

    /* =====================================================
       RECHERCHE INSTANTANÉE
    ===================================================== */

    resultSearch.addEventListener('input', function () {

        resultSearchTerm = this.value;

        renderResults();

    });

    /* =====================================================
       EXPORT CSV
    ===================================================== */

    function exportCSV() {

        const rows = [[
            'Département',
            'Cours',
            'Titre',
            'Complément du titre',
            'Année',
            'Notice',
            'Cote',
            'Code-barres',
            'Section',
            'Type'
        ]];

        getAllVisibleRows().forEach(row => {

            const book = row.book;
            const copy = row.copy;

            rows.push([

                row.departement.name || '',
                row.course.name || '',
                book.tit1 || '',
                book.tit4 || '',
                book.year || '',
                book.notice_id || '',
                copy?.expl_cote || '',
                copy?.expl_cb || '',
                copy?.section_libelle || '',
                copy?.tdoc_libelle || ''

            ]);

        });

        const csv = '\uFEFF' + rows.map(row =>
            row.map(value =>
                `"${String(value ?? '').replace(/"/g, '""')}"`
            ).join(';')
        ).join('\r\n');

        const blob = new Blob([csv], {
            type: 'text/csv;charset=utf-8;'
        });

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');

        link.href = url;
        link.download = 'livres-par-cours.csv';

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);
    }

    /* =====================================================
       EXPORT PDF
    ===================================================== */

    function exportPDF() {
        window.print();
    }

    /* =====================================================
       ÉVÉNEMENTS
    ===================================================== */

    departmentSelect.addEventListener('change', onDepartmentChange);

    searchMode.addEventListener('change', updateSearchMode);

    courseSelect.addEventListener('change', function () {
        updateSearchButton();
        resetResults();
    });

    toggleAllButton.addEventListener('click', toggleAllCourses);

    checkboxContainer.addEventListener('change', function () {
        updateCourseSelection();
        resetResults();
    });

    loadButton.addEventListener('click', loadBooks);

    csvButton.addEventListener('click', exportCSV);

    pdfButton.addEventListener('click', exportPDF);

    resetButton.addEventListener('click', resetResults);

    restoreBooksButton.addEventListener('click', restoreBooks);

    /* =====================================================
       INITIALISATION
    ===================================================== */

    loadDepartements();

});
</script>

@endpush

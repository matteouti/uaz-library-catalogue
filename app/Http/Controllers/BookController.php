<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notice;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class BookController extends Controller
{
    /*public function index(Request $request)
    {
        // 🔍 Mot recherché
        $search = trim($request->input('search'));

        // 📚 Requête principale
        $query = Notice::query()
            ->with([
                'authors',
                'exemplaires.section',
                'exemplaires.type'

            ]);

        // =====================================================
        // 🔍 RECHERCHE
        // =====================================================
        if ($search) {

            // ✅ Nettoyage
            $normalized = Str::lower($search);

            // ✅ Découpage des mots
            $keywords = array_filter(explode(' ', $normalized));

            $query->where(function ($mainQuery) use ($keywords) {

                foreach ($keywords as $word) {

                    $mainQuery->where(function ($q) use ($word) {

                        // -----------------------------------
                        // 📚 RECHERCHE DANS NOTICES
                        // -----------------------------------
                        $q->whereRaw('LOWER(tit1) LIKE ?', ["%{$word}%"])
                          ->orWhereRaw('LOWER(tit4) LIKE ?', ["%{$word}%"])
                          ->orWhereRaw('LOWER(n_resume) LIKE ?', ["%{$word}%"])
                          ->orWhereRaw('LOWER(n_contenu) LIKE ?', ["%{$word}%"])
                          ->orWhereRaw('LOWER(index_l) LIKE ?', ["%{$word}%"])
                          ->orWhereRaw('LOWER(index_matieres) LIKE ?', ["%{$word}%"]);

                    });

                }

            });

            // -----------------------------------
            // ✍️ RECHERCHE DANS AUTEURS
            // -----------------------------------
            $query->orWhereHas('authors', function ($q) use ($keywords) {

                foreach ($keywords as $word) {

                    $q->whereRaw('LOWER(author_name) LIKE ?', ["%{$word}%"])
                      ->orWhereRaw('LOWER(author_rejete) LIKE ?', ["%{$word}%"])
                      ->orWhereRaw('LOWER(index_author) LIKE ?', ["%{$word}%"]);

                }

            });

            // =====================================================
            // ⭐ SCORE DE PERTINENCE
            // =====================================================

            $safeSearch = addslashes($normalized);

            $query->addSelect([
                '*',
                DB::raw("
                    CASE

                        WHEN LOWER(tit1) = '{$safeSearch}' THEN 100

                        WHEN LOWER(tit1) LIKE '{$safeSearch}%' THEN 80

                        WHEN LOWER(tit1) LIKE '%{$safeSearch}%' THEN 60

                        WHEN LOWER(tit4) LIKE '%{$safeSearch}%' THEN 40

                        WHEN LOWER(index_l) LIKE '%{$safeSearch}%' THEN 30

                        ELSE 1

                    END AS relevance_score
                ")
            ])

            ->orderByDesc('relevance_score')
            ->orderByDesc('year')
            ->orderBy('tit1');

        } else {

                // =====================================================
                // 🎲 AFFICHAGE ALEATOIRE
                // =====================================================

                $query
                    ->has('authors')
                    ->has('exemplaires')
                    ->whereNotNull('tit1')
                    ->inRandomOrder();

        }

        // =====================================================
        // 📄 PAGINATION
        // =====================================================

        $books = $query
            ->paginate(50)
            ->withQueryString();

        // =====================================================
        // 👀 RETOUR VUE
        // =====================================================

        return view('books.index', [
            'books' => $books,
            'search' => $search
        ]);
    }*/
    public function index(Request $request)
    {
        $search = trim($request->input('search'));

        $query = Notice::query()
            ->select([
                'notice_id',
                'tit1',
                'tit4',
                'year',
                'npages',
                'n_contenu'
            ])
            ->with([
                'authors:author_id,author_name,author_rejete',
                'exemplaires:expl_id,expl_notice,expl_cote,expl_section,expl_typdoc',
                'exemplaires.section:idsection,section_libelle',
                'exemplaires.type:idtyp_doc,tdoc_libelle'
            ]);

        // =====================================================
        // 🔍 SEARCH OPTIMISÉ
        // =====================================================
        if ($search) {

            $normalized = Str::lower($search);
            $keywords = array_filter(explode(' ', $normalized));

            $query->where(function ($q) use ($keywords) {

                foreach ($keywords as $word) {

                    $q->where(function ($sub) use ($word) {

                        $like = "%{$word}%";

                        $sub->where('tit1', 'LIKE', $like)
                            ->orWhere('tit4', 'LIKE', $like)
                            ->orWhere('n_resume', 'LIKE', $like)
                            ->orWhere('n_contenu', 'LIKE', $like)
                            ->orWhere('index_l', 'LIKE', $like)
                            ->orWhere('index_matieres', 'LIKE', $like);

                    });

                }

            });

            // 🔍 AUTEURS (optimisé)
            $query->orWhereHas('authors', function ($q) use ($keywords) {

                foreach ($keywords as $word) {

                    $q->where(function ($sub) use ($word) {

                        $like = "%{$word}%";

                        $sub->where('author_name', 'LIKE', $like)
                            ->orWhere('author_rejete', 'LIKE', $like)
                            ->orWhere('index_author', 'LIKE', $like);

                    });

                }

            });

            // =====================================================
            // ⭐ SCORE AMÉLIORÉ (multi-mots)
            // =====================================================

            $scoreSql = [];

            foreach ($keywords as $word) {
                $safe = addslashes($word);

                $scoreSql[] = "
                    (CASE
                        WHEN tit1 LIKE '{$safe}%' THEN 50
                        WHEN tit1 LIKE '%{$safe}%' THEN 30
                        WHEN tit4 LIKE '%{$safe}%' THEN 20
                        WHEN index_l LIKE '%{$safe}%' THEN 10
                        ELSE 0
                    END)
                ";
            }

            $scoreExpression = implode(' + ', $scoreSql);

            $query->addSelect(DB::raw("($scoreExpression) as relevance_score"))
                ->orderByDesc('relevance_score')
                ->orderByDesc('year')
                ->orderBy('tit1');

        } else {

            // =====================================================
            // 🎲 RANDOM OPTIMISÉ (éviter inRandomOrder lourd)
            // =====================================================

            $ids = Notice::inRandomOrder()
                ->limit(100)
                ->pluck('notice_id');

            $query->whereIn('notice_id', $ids);
        }

        // =====================================================
        // 📄 PAGINATION
        // =====================================================

        $books = $query
            ->paginate(20)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'search' => $search
        ]);
    }


    /*public function bySection(Request $request)
    {
        // 📌 Section (sécurisée)
        $sectionId = (int) $request->input('section', 27);

        // 🔍 Recherche
        $search = trim($request->input('search'));

        // 📚 Base query
        $query = Notice::query()
            ->with([
                'authors',
                'exemplaires.section',
                'exemplaires.type'
            ])
            ->whereHas('exemplaires', function ($q) use ($sectionId) {
                $q->where('expl_section', $sectionId);
            })
            ->whereNotNull('tit1');

        // =====================================================
        // 🔍 RECHERCHE
        // =====================================================
        if (!empty($search)) {

            $normalized = Str::lower($search);

            $query->where(function ($q) use ($normalized) {

                $q->whereRaw('LOWER(tit1) LIKE ?', ["%{$normalized}%"])
                ->orWhereRaw('LOWER(tit4) LIKE ?', ["%{$normalized}%"])

                ->orWhereHas('authors', function ($a) use ($normalized) {
                    $a->whereRaw('LOWER(author_name) LIKE ?', ["%{$normalized}%"])
                        ->orWhereRaw('LOWER(author_rejete) LIKE ?', ["%{$normalized}%"]);
                });

            });
        }

        // =====================================================
        // 📄 PAGINATION
        // =====================================================
        $books = $query
            ->orderBy('tit1')
            ->paginate(50)
            ->withQueryString();

        // =====================================================
        // 📊 SECTIONS + COUNT
        // =====================================================
        $sections = DB::table('docs_section as s')
            ->leftJoin('exemplaires as e', 's.idsection', '=', 'e.expl_section')
            ->select(
                's.idsection',
                's.section_libelle',
                DB::raw('COUNT(e.expl_id) as total')
            )
            ->groupBy('s.idsection', 's.section_libelle')
            ->orderBy('s.section_libelle')
            ->get();

        return view('books.section', [
            'books' => $books,
            'sections' => $sections,
            'currentSection' => $sectionId,
            'search' => $search
        ]);
    }*/
        public function bySection(Request $request)
{
    $sectionId = (int) $request->input('section', 27);
    $search = trim($request->input('search'));

    $query = Notice::query()
        ->select([
            'notice_id',
            'tit1',
            'tit4',
            'year',
            'npages',
            'n_contenu',
            'index_n_gen'
        ])
        ->with([
            'authors:author_id,author_name,author_rejete',
            'exemplaires:expl_id,expl_notice,expl_cote,expl_section,expl_typdoc',
            'exemplaires.section:idsection,section_libelle',
            'exemplaires.type:idtyp_doc,tdoc_libelle'
        ])
        ->whereHas('exemplaires', function ($q) use ($sectionId) {
            $q->where('expl_section', $sectionId);
        })
        ->whereNotNull('tit1');

    // =====================================================
    // 🔍 SEARCH OPTIMISÉ
    // =====================================================
    if ($search) {

        $normalized = Str::lower($search);
        $keywords = array_filter(explode(' ', $normalized));

        $query->where(function ($q) use ($keywords) {

            foreach ($keywords as $word) {

                $q->where(function ($sub) use ($word) {

                    $like = "%{$word}%";

                    $sub->where('tit1', 'LIKE', $like)
                        ->orWhere('tit4', 'LIKE', $like)
                        ->orWhere('n_resume', 'LIKE', $like)
                        ->orWhere('n_contenu', 'LIKE', $like)
                        ->orWhere('index_l', 'LIKE', $like)
                        ->orWhere('index_matieres', 'LIKE', $like);

                });

            }

        });

        // 🔍 auteurs
        $query->orWhereHas('authors', function ($q) use ($keywords) {

            foreach ($keywords as $word) {

                $q->where(function ($sub) use ($word) {

                    $like = "%{$word}%";

                    $sub->where('author_name', 'LIKE', $like)
                        ->orWhere('author_rejete', 'LIKE', $like)
                        ->orWhere('index_author', 'LIKE', $like);

                });

            }

        });

        // =====================================================
        // ⭐ SCORE PERTINENCE
        // =====================================================
        $scoreSql = [];

        foreach ($keywords as $word) {
            $safe = addslashes($word);

            $scoreSql[] = "
                (CASE
                    WHEN tit1 LIKE '{$safe}%' THEN 50
                    WHEN tit1 LIKE '%{$safe}%' THEN 30
                    WHEN tit4 LIKE '%{$safe}%' THEN 20
                    WHEN index_l LIKE '%{$safe}%' THEN 10
                    ELSE 0
                END)
            ";
        }

        $scoreExpression = implode(' + ', $scoreSql);

        $query->addSelect(DB::raw("($scoreExpression) as relevance_score"))
            ->orderByDesc('relevance_score')
            ->orderByDesc('year')
            ->orderBy('tit1');

    } else {

        // ⚡ fallback rapide (pas de random lourd ici)
        $query->orderByDesc('year');
    }

    // =====================================================
    // 📄 PAGINATION
    // =====================================================
    $books = $query
        ->paginate(20)
        ->withQueryString();

    // =====================================================
    // 📊 SECTIONS OPTIMISÉES
    // =====================================================
    $sections = DB::table('docs_section as s')
        ->select([
            's.idsection',
            's.section_libelle',
            DB::raw('COUNT(e.expl_id) as total')
        ])
        ->leftJoin('exemplaires as e', function ($join) {
            $join->on('s.idsection', '=', 'e.expl_section');
        })
        ->groupBy('s.idsection', 's.section_libelle')
        ->orderBy('s.section_libelle')
        ->get();

    return view('books.section', [
        'books' => $books,
        'sections' => $sections,
        'currentSection' => $sectionId,
        'search' => $search
    ]);
}

    /*public function autocomplete(Request $request)
    {
        $search = trim($request->input('q'));
        $sectionId = (int) $request->input('section');

        // ⛔ éviter requêtes inutiles
        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $normalized = Str::lower($search);

        $results = Notice::query()
            ->whereHas('exemplaires', function ($q) use ($sectionId) {
                $q->where('expl_section', $sectionId);
            })
            ->where(function ($q) use ($normalized) {
                $q->whereRaw('LOWER(tit1) LIKE ?', ["%{$normalized}%"])
                ->orWhereRaw('LOWER(tit4) LIKE ?', ["%{$normalized}%"]);
            })
            ->limit(6)
            ->get(['notice_id', 'tit1']);

        return response()->json($results);
    }*/
        public function autocomplete(Request $request)
    {
        $search = trim($request->input('q'));
        $sectionId = (int) $request->input('section');

        if (strlen($search) < 2) {
            return response()->json([]);
        }

        $results = Notice::query()
            ->with('authors')
            ->whereHas('exemplaires', function ($q) use ($sectionId) {
                $q->where('expl_section', $sectionId);
            })
            ->where(function ($q) use ($search) {
                $q->where('tit1', 'LIKE', "%{$search}%")
                ->orWhere('tit4', 'LIKE', "%{$search}%");
            })
            ->limit(6)
            ->get();

        return response()->json($results);
    }

    public function stats()
    {
        $stats = DB::selectOne("
            SELECT
                (SELECT COUNT(*) FROM exemplaires) AS exemplaires,
                (SELECT COUNT(*) FROM notices) AS notices,
                (SELECT COUNT(*) FROM empr) AS emprunteurs,
                (SELECT COUNT(*) FROM authors) AS authors
        ");

        return (array) $stats;
    }
}

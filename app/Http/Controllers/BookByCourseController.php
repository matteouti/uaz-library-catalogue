<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookByCourseController extends Controller
{
    /**
     * Termes génériques qui ne suffisent pas à identifier
     * précisément le sujet d'un cours.
     */
    private const GENERIC_TERMS = [
        'developpement',
        'development',
        'introduction',
        'initiation',
        'general',
        'generale',
        'fondamentaux',
        'fondement',
        'principes',
        'notions',
        'etude',
        'etudes',
        'theorie',
        'theories',
        'pratique',
        'pratiques',
        'avance',
        'avancee',
        'bases',
        'basic',
        'basics',
        'generalites',
        'concepts',
        'concept',
        'systeme',
        'systemes',
        'management',
    ];

    /**
     * Trouver les livres correspondant à un cours.
     */
    public function booksByCourse(Request $request, $courseId)
    {
        $validated = $request->validate([
            'limit' => [
                'sometimes',
                'integer',
                'min:1',
                'max:50',
            ],
        ]);

        $course = Cours::with('departement')->findOrFail($courseId);

        // Extraction des mots-clés du cours.
        $keywords = $this->extractCourseKeywords($course->name);

        if (empty($keywords)) {
            return response()->json([
                'course' => [
                    'id' => $course->id,
                    'name' => trim($course->name),
                ],

                'departement' => $course->departement
                    ? [
                        'id' => $course->departement->id,
                        'name' => $course->departement->name,
                    ]
                    : null,

                'keywords' => [],
                'total' => 0,
                'books' => [],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Base de données locale
        |--------------------------------------------------------------------------
        */

        $db = DB::connection();

        /*
        |--------------------------------------------------------------------------
        | Champs utilisés pour la recherche
        |--------------------------------------------------------------------------
        */

        $searchFields = [
            'notices.tit1',
            'notices.tit4',
            'notices.n_resume',
            'notices.n_contenu',
            'notices.index_l',
            'notices.index_matieres',
            'notices.index_n_gen',
            'notices.index_n_contenu',
            'notices.index_sew',
            'notices.index_wew',
        ];

        /*
        |--------------------------------------------------------------------------
        | Poids des champs bibliographiques
        |--------------------------------------------------------------------------
        */

        $fieldWeights = [
            'notices.tit1'            => 12,
            'notices.tit4'            => 9,
            'notices.index_matieres'  => 8,
            'notices.index_l'         => 6,
            'notices.n_resume'        => 4,
            'notices.n_contenu'       => 2,
            'notices.index_n_contenu' => 2,
            'notices.index_n_gen'     => 2,
            'notices.index_sew'       => 1,
            'notices.index_wew'       => 1,
        ];

        /*
        |--------------------------------------------------------------------------
        | Poids des mots-clés
        |--------------------------------------------------------------------------
        */

        $keywordWeights = $this->getCourseKeywordWeights($keywords);

        /*
        |--------------------------------------------------------------------------
        | Requête principale
        |--------------------------------------------------------------------------
        */

        $query = $db->table('notices')
            ->select([
                'notices.notice_id',
                'notices.tit1',
                'notices.tit4',
                'notices.year',
                'notices.npages',
                'notices.n_resume',
                'notices.n_contenu',
            ]);

        // Un livre doit posséder au moins un exemplaire.
        $query->whereExists(function ($subQuery) {
            $subQuery->selectRaw('1')
                ->from('exemplaires as ex')
                ->whereColumn(
                    'ex.expl_notice',
                    'notices.notice_id'
                );
        });

        /*
        |--------------------------------------------------------------------------
        | Filtrage des mots-clés
        |--------------------------------------------------------------------------
        */

        $specificKeywords = array_values(array_filter(
            $keywords,
            fn ($keyword) => !in_array(
                $keyword,
                self::GENERIC_TERMS,
                true
            )
        ));

        $requiredKeywords = !empty($specificKeywords)
            ? $specificKeywords
            : $keywords;

        $query->where(function ($q) use (
            $requiredKeywords,
            $searchFields
        ) {
            foreach ($requiredKeywords as $keyword) {
                foreach ($searchFields as $field) {
                    [$match, $bindings] = $this->keywordMatch(
                        $field,
                        $keyword
                    );

                    $q->orWhereRaw($match, $bindings);
                }
            }
        });

        /*
        |--------------------------------------------------------------------------
        | Calcul du score de pertinence
        |--------------------------------------------------------------------------
        */

        $scoreParts = [];
        $scoreBindings = [];

        foreach ($keywords as $keyword) {

            $keywordWeight = $keywordWeights[$keyword] ?? 5;

            foreach ($fieldWeights as $field => $fieldWeight) {

                $score = $keywordWeight * $fieldWeight;

                [$match, $bindings] = $this->keywordMatch(
                    $field,
                    $keyword
                );

                $scoreParts[] = "
                    CASE
                        WHEN $match THEN {$score}
                        ELSE 0
                    END
                ";

                array_push($scoreBindings, ...$bindings);
            }

            // Bonus pour un mot présent dans le titre principal.
            $titleBonus = $keywordWeight * 5;

            [$match, $bindings] = $this->keywordMatch(
                'notices.tit1',
                $keyword
            );

            $scoreParts[] = "
                CASE
                    WHEN $match THEN {$titleBonus}
                    ELSE 0
                END
            ";

            array_push($scoreBindings, ...$bindings);
        }

        /*
        |--------------------------------------------------------------------------
        | Bonus : plusieurs mots dans le même titre
        |--------------------------------------------------------------------------
        */

        $titleMatchParts = [];
        $titleMatchBindings = [];

        foreach ($keywords as $keyword) {

            [$match, $bindings] = $this->keywordMatch(
                'notices.tit1',
                $keyword
            );

            $titleMatchParts[] = "
                CASE
                    WHEN $match THEN 1
                    ELSE 0
                END
            ";

            array_push($titleMatchBindings, ...$bindings);
        }

        if (count($titleMatchParts) >= 2) {

            $scoreParts[] = "
                CASE
                    WHEN (
                        " . implode(' + ', $titleMatchParts) . "
                    ) >= 2
                    THEN 30
                    ELSE 0
                END
            ";

            $scoreBindings = array_merge(
                $scoreBindings,
                $titleMatchBindings
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Bonus : correspondance dans le titre et les matières
        |--------------------------------------------------------------------------
        */

        $subjectMatchParts = [];
        $subjectMatchBindings = [];

        foreach ($keywords as $keyword) {

            [$subjectMatch, $subjectBindings] = $this->keywordMatch(
                'notices.index_matieres',
                $keyword
            );

            [$titleMatch, $titleBindings] = $this->keywordMatch(
                'notices.tit1',
                $keyword
            );

            $subjectMatchParts[] = "
                CASE
                    WHEN (
                        $subjectMatch OR $titleMatch
                    )
                    THEN 1
                    ELSE 0
                END
            ";

            array_push(
                $subjectMatchBindings,
                ...$subjectBindings,
                ...$titleBindings
            );
        }

        if (count($subjectMatchParts) >= 2) {

            $scoreParts[] = "
                CASE
                    WHEN (
                        " . implode(' + ', $subjectMatchParts) . "
                    ) >= 2
                    THEN 20
                    ELSE 0
                END
            ";

            $scoreBindings = array_merge(
                $scoreBindings,
                $subjectMatchBindings
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Ajouter le score à la requête
        |--------------------------------------------------------------------------
        */

        $query->selectRaw(
            '(' . implode(' + ', $scoreParts) . ') AS relevance_score',
            $scoreBindings
        );

        /*
        |--------------------------------------------------------------------------
        | Nombre de mots-clés différents trouvés
        |--------------------------------------------------------------------------
        */

        $keywordMatchParts = [];
        $keywordMatchBindings = [];

        foreach ($keywords as $keyword) {

            $fieldConditions = [];

            foreach ($searchFields as $field) {

                [$match, $bindings] = $this->keywordMatch(
                    $field,
                    $keyword
                );

                $fieldConditions[] = $match;

                array_push(
                    $keywordMatchBindings,
                    ...$bindings
                );
            }

            $keywordMatchParts[] = "
                CASE
                    WHEN (
                        " . implode(' OR ', $fieldConditions) . "
                    )
                    THEN 1
                    ELSE 0
                END
            ";
        }

        $query->selectRaw(
            '(' . implode(' + ', $keywordMatchParts) . ') AS matched_keywords',
            $keywordMatchBindings
        );

        /*
        |--------------------------------------------------------------------------
        | Classement par pertinence
        |--------------------------------------------------------------------------
        */

        $query
            ->orderByDesc('relevance_score')
            ->orderByDesc('matched_keywords')
            ->orderBy('notices.tit1');

        /*
        |--------------------------------------------------------------------------
        | Limite des résultats
        |--------------------------------------------------------------------------
        */

        $limit = min(
            max((int) $request->get('limit', 20), 1),
            50
        );

        $books = $query
            ->limit($limit)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Récupération des exemplaires
        |--------------------------------------------------------------------------
        */

        $noticeIds = $books->pluck('notice_id')->all();

        $exemplaires = collect();

        if (!empty($noticeIds)) {

            $exemplaires = $db
                ->table('exemplaires as ex')

                ->leftJoin(
                    'docs_section as s',
                    's.idsection',
                    '=',
                    'ex.expl_section'
                )

                ->leftJoin(
                    'docs_type as t',
                    't.idtyp_doc',
                    '=',
                    'ex.expl_typdoc'
                )

                ->whereIn('ex.expl_notice', $noticeIds)

                ->select([
                    'ex.expl_id',
                    'ex.expl_notice',
                    'ex.expl_cb',
                    'ex.expl_cote',
                    'ex.expl_section',
                    'ex.expl_typdoc',
                    's.section_libelle',
                    't.tdoc_libelle',
                ])

                ->orderBy('ex.expl_cote')

                ->get()

                ->groupBy('expl_notice');
        }

        /*
        |--------------------------------------------------------------------------
        | Associer les exemplaires à chaque livre
        |--------------------------------------------------------------------------
        */

        $books = $books->map(function ($book) use ($exemplaires) {

            $copies = $exemplaires
                ->get($book->notice_id, collect())
                ->values();

            $book->exemplaires = $copies;

            $book->total_exemplaires = $copies->count();

            return $book;

        })
        ->filter(fn ($book) => $book->total_exemplaires > 0)
        ->values();

        /*
        |--------------------------------------------------------------------------
        | Réponse JSON
        |--------------------------------------------------------------------------
        */

        return response()->json([
            'course' => [
                'id' => $course->id,
                'name' => trim($course->name),
            ],

            'departement' => $course->departement
                ? [
                    'id' => $course->departement->id,
                    'name' => $course->departement->name,
                ]
                : null,

            'keywords' => $keywords,

            'total' => $books->count(),

            'books' => $books,
        ]);
    }

    /**
     * Extraire les mots importants d'un nom de cours.
     */
    private function extractCourseKeywords(string $courseName): array
    {
        $stopWords = [

            // Français
            'a', 'à', 'au', 'aux', 'avec', 'dans',
            'de', 'des', 'du', 'en', 'et', 'la',
            'le', 'les', 'pour', 'sur',

            // Anglais
            'the', 'of', 'and', 'in', 'to',

            // Niveaux
            'i', 'ii', 'iii', 'iv', 'v', 'vi',
            'vii', 'viii',

            // Termes génériques
            'cours',
            'introduction',
            'initiation',
            'général',
            'générale',
            'generale',
        ];

        $technicalTerms = [
            'php', 'sql', 'api', 'uml', 'css',
            'html', 'xml', 'c', 'c++', 'c#',
            'r', 'go', 'java', 'js', 'web',
            'net', 'ios', 'aws', 'git', 'linux',
            'unix', 'mysql', 'mongodb', 'postgresql',
            'python', 'javascript', 'laravel',
            'vue', 'react', 'angular', 'android',
        ];

        $text = mb_strtolower(
            trim($courseName),
            'UTF-8'
        );

        // Nettoyage du texte.
        $text = preg_replace(
            '/[^\p{L}\p{N}+#.]+/u',
            ' ',
            $text
        );

        $words = preg_split(
            '/\s+/u',
            trim($text)
        );

        $keywords = [];

        foreach ($words as $word) {

            $word = trim($word);

            if ($word === '') {
                continue;
            }

            if (is_numeric($word)) {
                continue;
            }

            if (in_array($word, $stopWords, true)) {
                continue;
            }

            if (
                mb_strlen($word, 'UTF-8') < 4 &&
                !in_array($word, $technicalTerms, true)
            ) {
                continue;
            }

            $keywords[] = $word;
        }

        return array_values(array_unique($keywords));
    }

    /**
     * Déterminer le poids de chaque mot-clé.
     */
    private function getCourseKeywordWeights(array $keywords): array
    {
        $technicalTerms = [
            'php',
            'sql',
            'mysql',
            'postgresql',
            'mongodb',
            'javascript',
            'java',
            'python',
            'c++',
            'c#',
            'html',
            'css',
            'xml',
            'uml',
            'api',
            'linux',
            'unix',
            'git',
            'ios',
            'android',
            'aws',
            'laravel',
            'vue',
            'react',
            'angular',
        ];

        $weights = [];

        foreach ($keywords as $keyword) {

            if (in_array($keyword, $technicalTerms, true)) {

                $weights[$keyword] = 15;

            } elseif (in_array(
                $keyword,
                self::GENERIC_TERMS,
                true
            )) {

                $weights[$keyword] = 2;

            } else {

                $weights[$keyword] = 6;
            }
        }

        return $weights;
    }

    /**
     * Construire la condition SQL pour rechercher un mot entier.
     */
    private function keywordMatch(string $field, string $keyword): array
    {
        $stem = $this->keywordStem($keyword);

        return [
            "(LOWER($field) LIKE ? AND LOWER($field) REGEXP ?)",
            [
                '%' . $stem . '%',
                $this->keywordRegex($stem),
            ],
        ];
    }

    /**
     * Retirer les terminaisons courantes.
     */
    private function keywordStem(string $keyword): string
    {
        $stem = mb_strtolower($keyword, 'UTF-8');

        foreach (['/[sx]$/u', '/e$/u'] as $ending) {

            $shorter = preg_replace($ending, '', $stem);

            if (mb_strlen($shorter, 'UTF-8') >= 4) {
                $stem = $shorter;
            }
        }

        return $stem;
    }

    /**
     * Construire une expression régulière compatible MySQL/MariaDB.
     */
    private function keywordRegex(string $stem): string
    {
        $accentGroups = [
            'aàâä',
            'eéèêë',
            'iîï',
            'oôö',
            'uùûü',
            'cç',
        ];

        $variants = [];

        foreach ($accentGroups as $group) {

            $letters = mb_str_split($group);

            foreach ($letters as $letter) {

                $variants[$letter] = '(' .
                    implode('|', $letters) .
                    ')';
            }
        }

        $body = '';

        foreach (mb_str_split($stem) as $char) {

            $body .= $variants[$char]
                ?? (
                    in_array($char, ['+', '.'], true)
                        ? "[$char]"
                        : $char
                );
        }

        $ending = mb_strlen($stem, 'UTF-8') >= 4
            ? '[[:alpha:]]{0,3}[[:digit:]]*'
            : '[[:digit:]]*';

        return '(^|[^[:alnum:]])' .
            $body .
            $ending .
            "([^[:alnum:]'’]|$)";
    }

    /**
     * Rechercher les livres correspondant à plusieurs cours.
     */
    public function booksByCourses(Request $request)
    {
        $validated = $request->validate([

            'course_ids' => [
                'required',
                'array',
                'min:1',
                'max:50',
            ],

            'course_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:cours,id',
            ],

            'limit' => [
                'sometimes',
                'integer',
                'min:1',
                'max:50',
            ],

        ]);

        $results = [];

        foreach ($validated['course_ids'] as $courseId) {

            $response = $this->booksByCourse(
                $request,
                $courseId
            );

            $results[] = $response->getData(true);
        }

        return response()->json([
            'total_courses' => count($results),
            'results' => $results,
        ]);
    }
}

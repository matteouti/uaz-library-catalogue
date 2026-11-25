<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\BookByCourseController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// HOME
Route::get('/', [DashboardController::class, 'index'])->name('home');

Route::view('/dashboard', 'pages.dashboard');


// ======================================================
// BOOKS
// ======================================================

Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');

Route::view('/books/create', 'books.create')
    ->name('books.create');

Route::view('/books/show', 'books.show')
    ->name('books.show');

Route::get('/books/by-sections', [BookController::class, 'bySection'])
    ->name('books.bySection');

Route::view('/bookByCourse', 'bookByCourse.bookByCourse')
    ->name('bookByCourse');

Route::get('/departements/allcours', [DepartementController::class, 'allcours'])
    ->name('departements.allcours');

Route::get('/courses/{courseId}/books', [
    BookByCourseController::class,
    'booksByCourse'
])->name('courses.books');

Route::post('/courses/books/multiple', [
    BookByCourseController::class,
    'booksByCourses'
])->name('courses.books.multiple');

Route::get('/books/autocomplete', [BookController::class, 'autocomplete'])
    ->name('books.autocomplete');


// ======================================================
// STAFF
// ======================================================

Route::view('/staff', 'staff.staff')
    ->name('staff');


// ======================================================
// FAQ & BLOG
// ======================================================

Route::view('/faq', 'faq.faq')
    ->name('faq');

Route::view('/hour', 'blog.blog')
    ->name('blog');


// ======================================================
// PROMOTIONS
// ======================================================

Route::prefix('promotions')->group(function () {

    // LISTE DES PROMOTIONS
    Route::get('/', [PromotionController::class, 'index'])
        ->name('promotions.index');

    // DETAIL D'UNE PROMOTION
    Route::get('/{year}', [PromotionController::class, 'show'])
        ->whereNumber('year')
        ->name('promotions.show');

});


// ======================================================
// LANGUAGE
// ======================================================

Route::get('/lang/{locale}', function ($locale) {

    abort_unless(in_array($locale, ['fr', 'en']), 404);

    session(['locale' => $locale]);

    return redirect()->back();

})->name('lang.switch');


// ======================================================
// TEST
// ======================================================

Route::get('/test-locale', function () {
    dd(session()->all());
});


// ======================================================
// VIRTUAL TOUR
// ======================================================

Route::view('/virtual-tour', 'virtual-tour.index')
    ->name('virtual-tour.index');

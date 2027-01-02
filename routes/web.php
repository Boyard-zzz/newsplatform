<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;



Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/nieuws/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::post('/nieuws/{article:slug}/reacties', [CommentController::class, 'store'])->name('comments.store');

// Beheerkant (voor het toevoegen, bewerken en verwijderen van artikelen)
Route::prefix('beheer')->name('admin.')->group(function () {
    Route::resource('artikelen', AdminArticleController::class)
        ->parameters(['artikelen' => 'article'])
        ->except(['show'])


});
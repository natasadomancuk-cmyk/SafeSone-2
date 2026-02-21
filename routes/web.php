<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SafeRequestController;
use App\Http\Controllers\DashboardController;
use App\Models\Page;
use Illuminate\Support\Facades\Route;


Route::get('/', function () { return view('welcome'); });


Route::get('/news', [DashboardController::class, 'publicNews'])->name('news');
Route::get('/stories', [DashboardController::class, 'publicStories'])->name('stories');

Route::get('/about', function () {
    $page = Page::where('slug', 'about')->firstOrFail();
    return view('about', compact('page'));
})->name('about');

Route::get('/help', function () {
    $page = Page::where('slug', 'help')->firstOrFail();
    return view('help', compact('page'));
})->name('help');

Route::get('/contacts', function () { return view('contacts'); })->name('contacts');


Route::post('/help/store', [SafeRequestController::class, 'store'])->name('help.store');


Route::middleware(['auth', 'verified'])->group(function () {
    
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

  
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
    Route::post('/dashboard/news', [SafeRequestController::class, 'storeNews'])->name('news.store');
    Route::patch('/dashboard/news/{id}', [SafeRequestController::class, 'updateNews'])->name('news.update');
    Route::delete('/dashboard/news/{id}', [SafeRequestController::class, 'destroyNews'])->name('news.destroy');
    
    Route::post('/dashboard/stories', [SafeRequestController::class, 'storeStory'])->name('stories.store');
    Route::patch('/dashboard/stories/{id}', [SafeRequestController::class, 'updateStory'])->name('stories.update');
    Route::delete('/dashboard/stories/{id}', [SafeRequestController::class, 'destroyStory'])->name('stories.destroy');

    Route::patch('/dashboard/pages/{id}', [SafeRequestController::class, 'updatePage'])->name('pages.update');
    
    Route::delete('/dashboard/user/{id}', [SafeRequestController::class, 'destroy'])->name('safe.destroy');
});

require __DIR__.'/auth.php';
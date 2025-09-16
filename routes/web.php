<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;

Route::get('/', fn() => view('welcome'));

Route::get('/dashboard', function () {
    // İstersen direkt proje listesine yönlendirebilirsin:
    return redirect()->route('projects.index');
    // ya da bir dashboard view dön:
    // return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth'])->group(function () {
    Route::resource('projects', ProjectController::class);

    // /projects/{project}/tasks
    Route::prefix('projects/{project}')->group(function () {
        Route::resource('tasks', TaskController::class)->shallow();
    });

    Route::get('/search', [App\Http\Controllers\SearchController::class, 'index'])->middleware('throttle:60,1')->name('search.index');
    Route::get('/search/suggestions', [App\Http\Controllers\SearchController::class, 'suggestions'])->middleware('throttle:120,1')->name('search.suggestions');

    // Collaborators
    Route::post('/projects/{project}/collaborators', [ProjectController::class, 'addCollaborator'])->name('projects.collaborators.add');
    Route::delete('/projects/{project}/collaborators/{user}', [ProjectController::class, 'removeCollaborator'])->name('projects.collaborators.remove');

});

require __DIR__.'/auth.php';

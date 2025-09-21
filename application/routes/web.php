<?php

use App\Http\Controllers\SqlController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\DocumentExportController;
use App\Http\Controllers\StatsController;


//Route::get('/', function () {
//    return [
//        'APP_ENV' => env('APP_ENV'),
//        'APP_DEBUG' => env('APP_DEBUG'),
//        'VITE_DEV_SERVER_URL' => env('VITE_DEV_SERVER_URL'),
//        'NODE_ENV' => env('NODE_ENV'),
//        'config_app_env' => config('app.env'),
//        'vite_manifest_exists' => file_exists(public_path('build/manifest.json')),
//        'vite_manifest_content' => file_exists(public_path('build/manifest.json')) ?
//            json_decode(file_get_contents(public_path('build/manifest.json')), true) : null
//    ];
//});

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/recent', [DashboardController::class, 'recent'])->name('dashboard.recent');

Route::post('/documents/{document_id}/tags', [DocumentController::class, 'syncTags'])->name('documents.tags.sync');
Route::resource('documents', DocumentController::class)->except(['index']);
Route::resource('tags', TagController::class);

Route::post('documents/{document}/revisions/{revision}/restore', [DocumentController::class, 'restoreRevision'])->name('documents.revisions.restore');
// Search
Route::get('search', [SearchController::class, 'index'])->name('search');

// Export
Route::get('documents/{document}/export', [DocumentExportController::class, 'show'])->name('documents.export');

Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
Route::put('/trash/{id}/restore', [TrashController::class, 'restore'])->name('trash.restore');
Route::delete('/trash/{id}/destroy', [TrashController::class, 'destroy'])->name('trash.destroy');
Route::post('/documents/{document}/revisions/{revision}/restore', [DocumentController::class, 'restoreRevision'])
    ->name('documents.revisions.restore');

Route::post('/sql-query/execute', [SqlController::class, 'execute'])->name('sql-query.execute');

Route::prefix('stats')->name('stats.')->group(function () {
    Route::get('/creation-timeline', [StatsController::class, 'creationTimeline'])->name('creation-timeline');
    Route::get('/folder-content-count', [StatsController::class, 'folderContentCount'])->name('folder-content-count');
    Route::get('/content-breakdown', [StatsController::class, 'contentBreakdown'])->name('content-breakdown');
    // Route::get('/top-revised', [StatsController::class, 'topRevisedDocuments'])->name('top-revised');
});
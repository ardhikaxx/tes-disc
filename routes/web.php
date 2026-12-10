<?php

use App\Http\Controllers\Admin\AppSettingController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DiscInterpretationController;
use App\Http\Controllers\Admin\DiscItemController;
use App\Http\Controllers\Admin\DiscParticipantController;
use App\Http\Controllers\Admin\DiscQuestionGroupController;
use App\Http\Controllers\Admin\DiscTestController;
use App\Http\Controllers\PublicSite\PublicHomeController;
use App\Http\Controllers\PublicSite\PublicResultController;
use App\Http\Controllers\PublicSite\PublicTestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Peserta & Pengunjung)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicHomeController::class, 'index'])->name('home');
Route::get('/kebijakan-privasi', [PublicHomeController::class, 'privacy'])->name('privacy');

Route::prefix('mulai')->name('test.')->group(function (): void {
    Route::get('/', [PublicTestController::class, 'instructions'])->name('instructions');
    Route::get('/identitas', [PublicTestController::class, 'identity'])->name('identity');
    Route::post('/', [PublicTestController::class, 'start'])
        ->middleware('throttle:disc-start')
        ->name('start');
});

Route::prefix('tes/{attempt}')->name('test.')->group(function (): void {
    Route::get('/', [PublicTestController::class, 'take'])->name('take');
    Route::post('/jawaban', [PublicTestController::class, 'saveAnswer'])
        ->middleware('throttle:disc-save')
        ->name('save-answer');
    Route::get('/review', [PublicTestController::class, 'review'])->name('review');
    Route::post('/submit', [PublicTestController::class, 'submit'])->name('submit');
});

Route::prefix('hasil/{attempt}')->name('result.')->group(function (): void {
    Route::get('/', [PublicResultController::class, 'show'])->name('show');
    Route::get('/cetak', [PublicResultController::class, 'print'])->name('print');
    Route::get('/unduh-pdf', [PublicResultController::class, 'pdf'])->name('pdf');
});

/*
|--------------------------------------------------------------------------
| Admin Authentication Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:admin-login')
        ->name('login.store');
    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Protected Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('tests', DiscTestController::class)->parameters(['tests' => 'discTest']);
        Route::post('tests/{discTest}/set-default', [DiscTestController::class, 'setDefault'])->name('tests.set-default');

        Route::prefix('versions/{version}')->name('versions.')->group(function (): void {
            Route::post('/clone', [DiscTestController::class, 'cloneVersion'])->name('clone');
            Route::post('/publish', [DiscTestController::class, 'publishVersion'])->name('publish');
            Route::get('/scoring', [DiscTestController::class, 'showScoring'])->name('scoring.show');
            Route::put('/scoring', [DiscTestController::class, 'updateScoring'])->name('scoring.update');

            Route::get('/groups', [DiscQuestionGroupController::class, 'index'])->name('groups.index');
            Route::post('/groups', [DiscQuestionGroupController::class, 'store'])->name('groups.store');
            Route::put('/groups/{group}', [DiscQuestionGroupController::class, 'update'])->name('groups.update');
            Route::delete('/groups/{group}', [DiscQuestionGroupController::class, 'destroy'])->name('groups.destroy');
            Route::post('/groups/reorder', [DiscQuestionGroupController::class, 'reorder'])->name('groups.reorder');

            Route::post('/items', [DiscItemController::class, 'store'])->name('items.store');
            Route::put('/items/{item}', [DiscItemController::class, 'update'])->name('items.update');
            Route::delete('/items/{item}', [DiscItemController::class, 'destroy'])->name('items.destroy');
        });

        Route::resource('interpretations', DiscInterpretationController::class)->except(['show']);

        Route::get('/participants', [DiscParticipantController::class, 'index'])->name('participants.index');
        Route::get('/participants/export', [DiscParticipantController::class, 'export'])->name('participants.export');
        Route::get('/participants/{attempt}', [DiscParticipantController::class, 'show'])->name('participants.show');

        Route::get('/settings', [AppSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AppSettingController::class, 'update'])->name('settings.update');
    });

<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Route;
use Workdo\AIImage\Http\Controllers\AIImageController;

Route::group(['middleware' => ['web', 'auth', 'verified','PlanModuleCheck:AIImage']], function () {
    Route::prefix('aiimage')->group(function () {
        Route::any('/', [AIImageController::class, 'index'])->name('ai.image.index');
        Route::any('/history', [AIImageController::class, 'history'])->name('ai.image.history');
        Route::any('/generate/image', [AIImageController::class, 'generate'])->name('generate.image');
        Route::any('delete/image/{id}', [AIImageController::class, 'destroy'])->name('delete.image');
    });
});

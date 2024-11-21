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
use Workdo\Newsletter\Http\Controllers\NewsletterController;
use Workdo\Newsletter\Http\Controllers\HistoryController;

Route::group(['middleware' => ['web', 'auth', 'verified','PlanModuleCheck:Newsletter']], function () {

    Route::post('filter',[NewsletterController::class,'filter'])->name('newsletter.filter');
    Route::post('newsletter/getcondition',[NewsletterController::class,'getcondition'])->name('newsletter.getcondition');
    Route::resource('newsletter', NewsletterController::class);
    Route::resource('newsletter-history', HistoryController::class);
});

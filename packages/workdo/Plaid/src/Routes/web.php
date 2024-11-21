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
use Workdo\Plaid\Http\Controllers\PlaidController;

Route::group(['middleware' => ['web', 'auth', 'verified','PlanModuleCheck:Plaid']], function () {
    Route::prefix('plaid')->group(function() {
        Route::any('/setting/store', [PlaidController::class,'setting'])->name('plaid.setting.store');
        Route::any('/auth', [PlaidController::class,'authenticate'])->name('plaid.auth');
        Route::any('/token-link/{link_token}', [PlaidController::class,'link'])->name('plaid.token.link');
        Route::any('/callback', [PlaidController::class,'callback'])->name('plaid.callback');
        Route::any('/transactions/{accessToken?}', [PlaidController::class,'transactions'])->name('plaid.bank.transactions');
        Route::any('/data-url', [PlaidController::class,'data_url'])->name('plaid.data-url');
        Route::any('add/deatil/{json}', [PlaidController::class,'add_deatil'])->name('plaid.add.deatil');
        Route::any('create', [PlaidController::class,'create'])->name('plaid.create');
    });
});

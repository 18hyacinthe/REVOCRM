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
use Workdo\Whatsapp\Http\Controllers\WhatsappController;

Route::group(['middleware' => ['web','auth','verified','PlanModuleCheck:Whatsapp']], function () {
    Route::prefix('whatsapp')->group(function () {
        Route::post('/setting/store', [WhatsappController::class,'setting'])->name('whatsapp.setting.store');
    });
});

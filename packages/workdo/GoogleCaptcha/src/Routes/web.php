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
use Workdo\GoogleCaptcha\Http\Controllers\GoogleCaptchaController;

Route::group(['middleware' => ['web', 'auth', 'verified','PlanModuleCheck:GoogleCaptcha']], function () {

    Route::post('/recaptcha-settings/store', [GoogleCaptchaController::class,'setting'])->name('recaptcha.setting.store');
});

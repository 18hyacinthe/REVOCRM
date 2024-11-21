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
use Workdo\Twilio\Http\Controllers\TwilioController;

Route::group(['middleware' => ['web' , 'auth' , 'verified','PlanModuleCheck:Twilio']], function () {
    Route::prefix('twilio')->group(function () {
        Route::post('/setting/store', [TwilioController::class,'setting'])->name('twilio.setting');
    });
});

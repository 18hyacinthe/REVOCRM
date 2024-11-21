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
use Workdo\GoogleAuthentication\Http\Controllers\LoginSecurityController;

Route::group(['middleware' => ['web', 'auth', 'verified','PlanModuleCheck:GoogleAuthentication']], function () {
    Route::post('/generateSecret', [LoginSecurityController::class,'generate2faSecret'])->name('generate2faSecret');
    Route::post('/enable2fa', [LoginSecurityController::class,'enable2fa'])->name('enable2fa');
    Route::post('/disable2fa', [LoginSecurityController::class,'disable2fa'])->name('disable2fa');
});
Route::middleware(['web'])->group(function ()
{
    Route::post('/2faVerify', function () {
        return redirect(request()->get('2fa_referrer'));
    })->name('2faVerify')->middleware('2fa');

});

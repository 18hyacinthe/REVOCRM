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
use Modules\CinetPay\Http\Controllers\CinetPayController;

Route::group(['middleware' => 'PlanModuleCheck:CinetPay'], function ()
{
    Route::prefix('cinetpay')->group(function() {
        Route::post('/setting/store', [CinetPayController::class,'setting'])->name('cinetpay.setting.store')->middleware(['auth']);
    });
});

Route::prefix('cinetpay')->group(function() {
    Route::post('/plan/company/payment', [CinetPayController::class,'planPayWithCinetPay'])->name('plan.pay.with.cinetpay')->middleware(['auth']);
    Route::post('/plan/company/payment/return', [CinetPayController::class,'planCinetPayReturn'])->name('plan.cinetpay.return')->middleware(['auth']);
    Route::post('/plan/company/payment/notify/', [CinetPayController::class,'planCinetPayNotify'])->name('plan.cinetpay.notify')->middleware(['auth']);

    Route::post('/invoice-pay-with-cinetpay', [CinetPayController::class,'invoicePayWithCinetPay'])->name('invoice.pay.with.sinetpay');
    Route::post('/invoice/payment/return', [CinetPayController::class,'invoiceCinetPayReturn'])->name('invoice.cinetpay.return');
    Route::post('/invoice/payment/notify/', [CinetPayController::class,'invoiceCinetPayNotify'])->name('invoice.cinetpay.notify');
});

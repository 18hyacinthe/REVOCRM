<?php

use Illuminate\Support\Facades\Route;
use Workdo\CMMS\Http\Controllers\CMMSController;
use Workdo\CMMS\Http\Controllers\CmmsPosController;
use Workdo\CMMS\Http\Controllers\ComponentController;
use Workdo\CMMS\Http\Controllers\ComponentsLogTimeController;
use Workdo\CMMS\Http\Controllers\FormController;
use Workdo\CMMS\Http\Controllers\LocationController;
use Workdo\CMMS\Http\Controllers\PartController;
use Workdo\CMMS\Http\Controllers\PartsLogTimeController;
use Workdo\CMMS\Http\Controllers\PmsController;
use Workdo\CMMS\Http\Controllers\PmsInvoiceController;
use Workdo\CMMS\Http\Controllers\PmsLogTimeController;
use Workdo\CMMS\Http\Controllers\SupplierController;
use Workdo\CMMS\Http\Controllers\WorkorderController;
use Workdo\CMMS\Http\Controllers\WorkrequestController;
use Workdo\CMMS\Http\Controllers\WosCommentController;
use Workdo\CMMS\Http\Controllers\WosInvoiceController;
use Workdo\CMMS\Http\Controllers\WosLogTimeController;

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

Route::middleware(['web', 'auth', 'verified', 'PlanModuleCheck:CMMS'])->group(function () {
    Route::prefix('cmms')->group(function () {

        Route::get('/dashboard', [CMMSController::class, 'index'])->name('cmms.dashboard');

        Route::post('/parts/associate/{module}/{id}', [PartController::class, 'associateParts'])->name('parts.associate');
        Route::get('/parts/associate/create/{module}/{id}', [PartController::class, 'associatePartsView'])->name('parts.associate.create');
        Route::any('/parts/associate_remove/{module}/{id}', [PartController::class, 'removeAssociateParts'])->name('parts.associate_remove');

        Route::resource('workorder', WorkorderController::class);
        Route::post('/workorder/{id}/file', [WorkorderController::class, 'fileUpload'])->name('workorder.file.upload');
        Route::get('/workorder/file/{fid}', [WorkorderController::class, 'fileDownload'])->name('workorder.file.download');
        Route::delete('/workorder/file/delete/{fid}', [WorkorderController::class, 'fileDelete'])->name('workorder.file.delete');
        Route::get('/wos/componentedit/{id}', [WorkorderController::class, 'componentsedit'])->name('wos.componentedit');
        Route::post('/wos/componentupdate', [WorkorderController::class, 'componentsupdate'])->name('wos.componentsupdate');
        Route::get('/workorder/task/complete', [WorkorderController::class, 'taskcomplete'])->name('workorder.task.complete');
        Route::post('/workorder/task/reopen/{id}', [WorkorderController::class, 'taskreopen'])->name('workorder.task.reopen');
        Route::post('/workorder/task/updatecomplete', [WorkorderController::class, 'updatetaskcomplete'])->name('workorder.task.updatecomplete');
        Route::post('/wos/workstatus', [WorkorderController::class, 'workstatus'])->name('wos.workstatus');
        Route::get('/workorder/complete/task', [WorkorderController::class, 'completetask'])->name('workorder.complete.task');
        Route::post('/getcomponent', [WorkorderController::class, 'getcomponent'])->name('getcomponent');
        Route::get('/workorder_import', [WorkorderController::class, 'wosimport'])->name('workorder_import');
        Route::post('/workorder/importcreate', [WorkorderController::class, 'wosimportCreate'])->name('workorder.importcreate');
        Route::post('workorder/data/import/', [WorkorderController::class, 'workorderImportdata'])->name('workorder.import.data');
        Route::get('workorder/import/modal', [WorkorderController::class, 'fileImportModal'])->name('workorder.import.modal');

        Route::resource('pms', PmsController::class);
        Route::post('/getparts', [PmsController::class, 'getparts'])->name('getparts');

        Route::resource('location', LocationController::class);
        Route::get('/change-location/{id}', [LocationController::class, 'changeCurrentLocation'])->name('change-location');

        Route::resource('cmms_pos', CmmsPosController::class);
        Route::post('get_parts', [CmmsPosController::class, 'get_parts'])->name('get_parts');
        Route::post('cmms_pos/product/destroy', [CmmsPosController::class, 'productDestroy'])->name('cmms_pos.product.destroy');
        Route::post('/getsupplier', [CmmsPosController::class, 'getsupplier'])->name('getsupplier');
        Route::post('/getitems', [CmmsPosController::class, 'getitems'])->name('getitems');
        Route::post('cmms-pos/items', [CmmsPosController::class, 'items'])->name('cmmsPos.items');
        Route::post('cmms-pos/product', [CmmsPosController::class, 'product'])->name('cmmsPos.product');
        Route::post('cmms-pos/parts', [CmmsPosController::class, 'getParts'])->name('cmmsPos.parts');

        Route::resource('component', ComponentController::class);
        Route::get('/component/file/{fid}', [ComponentController::class, 'fileDownload'])->name('component.file.download');
        Route::delete('/component/file/delete/{fid}', [ComponentController::class, 'fileDelete'])->name('component.file.delete');
        Route::post('/component/{id}/file', [ComponentController::class, 'fileUpload'])->name('component.file.upload');
        Route::get('/component/associate/create/{module}/{id}', [ComponentController::class, 'associatecomponentView'])->name('component.associate.create');
        Route::any('/component/associate_remove/{module}/{id}', [ComponentController::class, 'removeAssociatecomponent'])->name('component.associate_remove');
        Route::post('/component/associate/{module}/{id}', [ComponentController::class, 'associatecomponent'])->name('component.associate');

        Route::resource('supplier', SupplierController::class);
        Route::get('/supplier/associate/create/{module}/{id}', [SupplierController::class, 'associateSuppliersView'])->name('supplier.associate.create');
        Route::post('/supplier/associate/{module}/{id}', [SupplierController::class, 'associateSuppliers'])->name('supplier.associate');
        Route::delete('/supplier/associate_remove/{module}/{id}', [SupplierController::class, 'removeAssociateSuppliers'])->name('supplier.associate_remove');

        Route::resource('woslogtime', WosLogTimeController::class);

        Route::resource('wosinvoice', WosInvoiceController::class);

        Route::resource('woscomment', WosCommentController::class);

        Route::resource('cmms_pos', CmmsPosController::class);

        Route::resource('partslogtime', PartsLogTimeController::class);

        Route::resource('componentslogtime', ComponentsLogTimeController::class);

        Route::resource('pmsinvoice', PmsInvoiceController::class);

        Route::resource('pmslogtime', PmsLogTimeController::class);

        Route::put('/forms/design/{id}', [FormController::class, 'designUpdate'])->name('forms.design.update');

        Route::post('ckeditor/upload', [FormController::class, 'upload'])->name('ckeditor.upload');

        Route::post('ckeditors/upload', [FormController::class, 'ckupload'])->name('ckeditors.upload')->middleware('auth');
    });
});

Route::middleware(['web'])->group(function () {

    Route::get('/workrequest/QRCode/{id}', [WorkrequestController::class, 'QRCode'])->name('work_request.QRCode');
    Route::get('/workrequest/{id}/{lang}', [LocationController::class, 'work_request_portal'])->name('work_request.portal');
    Route::post('/workrequestsend', [WorkrequestController::class, 'store'])->name('work_request.sand');
});

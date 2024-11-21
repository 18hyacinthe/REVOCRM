<?php

use Illuminate\Support\Facades\Route;
use Workdo\Appointment\Entities\AppointmentCallback;
use Workdo\Appointment\Http\Controllers\AppointmentCallbackController;
use Workdo\Appointment\Http\Controllers\AppointmentController;
use Workdo\Appointment\Http\Controllers\AppointmentsController;
use Workdo\Appointment\Http\Controllers\DashboardController;
use Workdo\Appointment\Http\Controllers\PublicAppointmentController;
use Workdo\Appointment\Http\Controllers\QuestionController;
use Workdo\Appointment\Http\Controllers\ScheduleController;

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
Route::group(['middleware' => ['web', 'auth', 'verified','PlanModuleCheck:Appointment']], function () {
    Route::prefix('appointment')->group(function () {
        Route::get('/', [AppointmentController::class, 'index']);
    });

    Route::get('dashboard/appointment', [DashboardController::class, 'index'])->name('appointment.dashboard');

    Route::resource('appointments', AppointmentsController::class);
    Route::get('appointments-calender', [AppointmentsController::class, 'calender'])->name('appointments.calender');

    Route::get('appointment/{id}/scheduleshow', [AppointmentsController::class, 'scheduleshow'])->name('appointments.scheduleshow');

    Route::resource('questions', QuestionController::class);

    Route::resource('schedules', ScheduleController::class);

    Route::resource('appointment-callback', AppointmentCallbackController::class);

    Route::get('schedules/{id}/action', [ScheduleController::class, 'action'])->name('schedules.action');
    Route::post('schedules/changeaction', [ScheduleController::class, 'changeaction'])->name('schedules.changeaction');

    Route::get('callbacks/{id}/action', [AppointmentCallbackController::class, 'callbackaction'])->name('callback.callbackaction');
    Route::post('callbacks/changeaction', [AppointmentCallbackController::class, 'callbackchangeaction'])->name('callback.callbackchangeaction');
});

Route::group(['middleware' => ['web']], function () {

    Route::get('{slug}/appointments/{id}', [PublicAppointmentController::class, 'create'])->name('appointments');
    Route::post('{slug}/appointments-store/{id}', [PublicAppointmentController::class, 'store'])->name('public.appointments.store');
    Route::get('{slug}/appointment-search', [PublicAppointmentController::class, 'search'])->name('get.appointment.search');
    Route::post('{slug}/appointment/post/search', [PublicAppointmentController::class, 'appointmentSearch'])->name('appointment.search');
    Route::get('{slug}/appointment/{id}', [PublicAppointmentController::class, 'index'])->name('appointment.view');
    Route::post('{slug}/support-ticket/{id}', [PublicAppointmentController::class, 'CancelForm'])->name('appointment.cancel_form');
    Route::post('{slug}/appointment-callback/{id}', [PublicAppointmentController::class, 'Callback'])->name('appointment.callback');
    Route::get('/appointment/success', [PublicAppointmentController::class, 'showSuccessPage'])->name('appointment.success');
});

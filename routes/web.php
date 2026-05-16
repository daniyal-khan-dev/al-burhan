<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\UserContactController;
use App\Http\Controllers\User\AppointmentController as UserAppointmentController;
use App\Http\Controllers\Admin\DashBoardController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\FAQSController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\ViewersController;
use App\Http\Controllers\Admin\LogHistoryController;

Route::post('/set-session-id', function (Request $request) {
    session(['context_menu_id' => $request->id]);
    return response()->json(['status' => 'success']);
});

Route::get('/admin/login', [AuthController::class, 'loginView'])->middleware('redirect.authenticated')->name('login');
Route::post('/admin/login-api', [AuthController::class, 'login'])->name('login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout.submit');

Route::middleware(['no.admin', 'track.visitor'])->group(function () {
    Route::get('/', [HomeController::class, 'Home'])->name('home');
    Route::post('/contact/add', [UserContactController::class, 'Add'])->name('contact.add_api');
    Route::post('/appointment/book', [UserAppointmentController::class, 'Book'])->name('appointment.book_api');
});


Route::prefix('admin')->middleware(['is.admin', 'prevent-back-history'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashBoardController::class, 'Grid'])->name('dashboard');
    Route::get('/dashboard/visitors-chart', [DashBoardController::class, 'VisitorsChart'])->name('dashboard.visitors_chart');
    
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/', [UserController::class, 'Grid'])->name('user_gird');
        Route::post('/add-api', [UserController::class, 'Add'])->name('user_add_api');
        Route::post('/view', [UserController::class, 'View'])->name('user_view');
        Route::post('/edit', [UserController::class, 'Edit'])->name('user_edit');
         Route::post('/update_api', [UserController::class, 'Update'])->name('user_update_api');
        Route::post('/delete_api', [UserController::class, 'Delete'])->name('user_delete_api');
    });

    Route::prefix('service')->name('service.')->group(function () {
        Route::get('/', [ServiceController::class, 'Grid'])->name('service_grid');
        Route::post('/add-api', [ServiceController::class, 'Add'])->name('service_add_api');
        Route::post('/view', [ServiceController::class, 'View'])->name('service_view');
        Route::post('/edit', [ServiceController::class, 'Edit'])->name('service_edit');
         Route::post('/update_api', [ServiceController::class, 'Update'])->name('service_update_api');
        Route::post('/delete_api', [ServiceController::class, 'Delete'])->name('service_delete_api');
    });

    Route::prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/', [DoctorController::class, 'Grid'])->name('doctor_grid');
        Route::post('/add-api', [DoctorController::class, 'Add'])->name('doctor_add_api');
        Route::post('/view', [DoctorController::class, 'View'])->name('doctor_view');
        Route::post('/edit', [DoctorController::class, 'Edit'])->name('doctor_edit');
        Route::post('/update_api', [DoctorController::class, 'Update'])->name('doctor_update_api');
        Route::post('/delete_api', [DoctorController::class, 'Delete'])->name('doctor_delete_api');
    });

    Route::prefix('appointment')->name('appointment.')->group(function () {
        Route::get('/', [AdminAppointmentController::class, 'Grid'])->name('appointment_grid');
        Route::post('/view', [AdminAppointmentController::class, 'View'])->name('appointment_view');
        Route::post('/edit', [AdminAppointmentController::class, 'Edit'])->name('appointment_edit');
        Route::post('/update_api', [AdminAppointmentController::class, 'Update'])->name('appointment_update_api');
        Route::post('/delete_api', [AdminAppointmentController::class, 'Delete'])->name('appointment_delete_api');
    });

    Route::prefix('viewers')->name('viewers.')->group(function () {
        Route::get('/', [ViewersController::class, 'Grid'])->name('viewers_grid');
        Route::get('/month', [ViewersController::class, 'Month'])->name('viewers_month');
    });

    Route::prefix('log-history')->name('log_history.')->group(function () {
        Route::get('/', [LogHistoryController::class, 'Grid'])->name('log_history_grid');
        Route::get('/month', [LogHistoryController::class, 'Month'])->name('log_history_month');
    });

    Route::prefix('testimonial')->name('testimonial.')->group(function () {
        Route::get('/', [TestimonialController::class, 'Grid'])->name('testimonial_grid');
        Route::post('/add-api', [TestimonialController::class, 'Add'])->name('testimonial_add_api');
        Route::post('/view', [TestimonialController::class, 'View'])->name('testimonial_view');
        Route::post('/edit', [TestimonialController::class, 'Edit'])->name('testimonial_edit');
          Route::post('/update_api', [TestimonialController::class, 'Update'])->name('testimonial_update_api');
        Route::post('/delete_api', [TestimonialController::class, 'Delete'])->name('testimonial_delete_api');
    });

    Route::prefix('contact')->name('contact.')->group(function () {
        Route::get('/', [ContactController::class, 'Grid'])->name('contact_grid');
        Route::post('/view', [ContactController::class, 'View'])->name('contact_view');
    });

    Route::prefix('faqs')->name('faqs.')->group(function () {
        Route::get('/', [FAQSController::class, 'Grid'])->name('faqs_grid');
        Route::post('/add-api', [FAQSController::class, 'Add'])->name('faqs_add_api');
        Route::post('/view', [FAQSController::class, 'View'])->name('faqs_view');
        Route::post('/edit', [FAQSController::class, 'Edit'])->name('faqs_edit');
        Route::post('/update_api', [FAQSController::class, 'Update'])->name('faqs_update_api');
        Route::post('/delete_api', [FAQSController::class, 'Delete'])->name('faqs_delete_api');
    });
});

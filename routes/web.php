<?php

use Illuminate\Support\Facades\Notification;
use App\Models\User;
use App\Notifications\BloodAlert;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Super\DashboardController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Super\DonorsController;
use App\Http\Controllers\Super\HospitalController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\BloodRequestController;
use App\Http\Controllers\Super\DonationRequestController;
use App\Http\Controllers\Super\BloodRequestsAllController;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Auth::routes();
Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::prefix('admin')->middleware(['auth', 'Admin'])->group(function () {

    Route::get('/dashboard/admin', [App\Http\Controllers\Admin\DashboardController::class, 'indexAdmin'])->name('indexAdmin');
    Route::get('/dashboard/Staff', [StaffController::class, 'index'])->name('Staff');
    Route::get('/dashboard/Blood_request', [BloodRequestController::class, 'index'])->name('Blood_request');
    Route::post('/dashboard/donation-requests', [BloodRequestController::class, 'store'])->name('donation_requests');
    Route::get('/dashboard/Active_donation_requests', [BloodRequestController::class, 'show'])->name('Active_donation_requests');
    Route::get('/dashboard/donation/{id}', [BloodRequestController::class, 'donation'])->name('donation');
    Route::post('/dashboard/confirm-donation', [BloodRequestController::class, 'confirmDonation'])->name('confirm_donation');
    Route::delete('/dashboard/ADR/delet/{id}', [App\Http\Controllers\Admin\BloodRequestController::class, 'destroy'])->name('ADR_Delet');
    Route::get('/dashboard/Donors', [App\Http\Controllers\Admin\DonorsController::class, 'index'])->name('Donors');
    Route::get('/dashboard/BDA', [App\Http\Controllers\Admin\BloodRequestController::class, 'GET_BDA'])->name('GET_BDA');
    Route::get('/dashboard/Archive_donation/{id}', [BloodRequestController::class, 'Archive_donation'])->name('Archive_donation');


});

Route::prefix('Super')->middleware(['auth', 'SuperAdmin'])->group(function () {

    Route::get('/dashboard/superadmin', [DashboardController::class, 'indexSuper'])->name('indexSuper');
    Route::get('/dashboard/Donors', [DonorsController::class, 'index'])->name('Donors');
    Route::get('/Donors/edit/{id}', [DonorsController::class, 'edit'])->name('Donors_edit');
    Route::put('/Donors/{id}', [DonorsController::class, 'update'])->name('Donors_update');
    Route::delete('/Donors/{id}', [DonorsController::class, 'destroy'])->name('donors_destroy');
    //Hospital
    Route::get('/dashboard/Create_Hospital', [HospitalController::class, 'create'])->name('Create_Hospital');
    Route::post('/dashboard/hospitals_store', [HospitalController::class, 'store'])->name('hospitals_store');
    Route::get('/hospitals/edit/{hospital}', [HospitalController::class, 'edit'])->name('hospitals_edit');
    Route::put('/hospitals/{hospital}', [HospitalController::class, 'update'])->name('hospitals_update');
    Route::delete('/hospitals/delet/{hospital}', [HospitalController::class, 'destroy'])->name('hospitals_destroy');

    Route::get('/dashboard/Hospital', [HospitalController::class, 'index'])->name('Hospital');
    Route::get('/dashboard/Hospital_Staff/{id?}', [HospitalController::class, 'show'])->name('Hospital_Staff');

    Route::get('/dashboard/BloodRequestsAll', [BloodRequestsAllController::class, 'index'])->name('BloodRequestsAll');
    Route::get('/dashboard/donation/{id}', [BloodRequestController::class, 'donation'])->name('donation');

    Route::get('/dashboard/BDA', [BloodRequestsAllController::class, 'GET_BDA'])->name('GET_BDA');
    Route::get('/dashboard/Archive_donation/{id}', [BloodRequestController::class, 'Archive_donation'])->name('Archive_donation');
    Route::get('/dashboard/Archive_donation/{id}', [BloodRequestController::class, 'Archive_donation'])->name('Archive_donation');

});

Route::prefix('User')->middleware(['auth', 'User'])->group(function () {
    Route::get('/dashboard/User', [App\Http\Controllers\User\DashboardController::class, 'indexUser'])->name('index_User');
    Route::delete('/dashboard/been_received/{id}', [App\Http\Controllers\User\DashboardController::class, 'been_received'])->name('been_received');
    Route::get('/dashboard/Notifications_user/{id}', [App\Http\Controllers\User\DashboardController::class, 'Notifications_user'])->name('Notifications_user');
    Route::put('/dashboard/update/{id}', [App\Http\Controllers\User\DashboardController::class, 'update'])->name('user_update');

});

Route::group(['middleware' => ['auth']], function () {
    Route::resource('roles', RoleController::class);
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::resource('users', UserController::class);
    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/dashboard/Add_Staff', [StaffController::class, 'create'])->name('Add_Staff');
    Route::post('/dashboard/store_Staff', [StaffController::class, 'store'])->name('store_Staff');
    Route::get('/staff/edit/{id}', [StaffController::class, 'edit'])->name('edit_Staff');
    Route::put('/staff/update/{id}', [StaffController::class, 'update'])->name('update_Staff');
    Route::delete('/staff/delete/{id}', [StaffController::class, 'destroy'])->name('delete_user');
    Route::get('/dashboard/profile', [UserController::class, 'index_profile'])->name('index_profile');
    Route::put('/profile', [UserController::class, 'update_profile'])->name('profile.update');
});


// Route::get('/{page}', [AdminController::class, 'index']);

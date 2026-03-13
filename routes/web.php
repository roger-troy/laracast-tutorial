<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ResetPassword;
use App\Http\Controllers\Auth\ChangePassword;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RestrictedIpController;
use App\Http\Controllers\SystemLogController;
use App\Http\Middleware\AppAzure;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ParameterController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TwoFactorController;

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

Route::get('/', function () {
  return redirect('/login');
});

Route::get('/login', [LoginController::class, 'show'])->middleware(['guest', 'check.restricted.ips'])->name('login');
Route::get('/login/unknownuser', [LoginController::class, 'unknownuser'])->middleware('guest')->name('login.unknownuser');
Route::get('/blocked', [RestrictedIpController::class, 'blocked'])->name('blocked');

Route::group(['middleware' => 'check.restricted.ips'], function () {
  Route::post('/login', [LoginController::class, 'login'])->middleware('login.ip.throttle')->name('login.perform');

  Route::group(['middleware' => 'guest'], function () {
    Route::get('/login/azure', [AppAzure::class, 'azure'])->name('azure.login');
    Route::get('/login/azurecallback', [AppAzure::class, 'azurecallback'])->name('azure.callback');

    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

    // Route::get('/login/myneda', [LoginController::class, 'showmyneda'])->name('login.showmyneda');
    // Route::post('/login/myneda', [LoginController::class, 'loginmyneda'])->name('login.myneda');

    Route::get('/reset-password', [ResetPassword::class, 'show'])->name('reset');
    Route::post('/reset-password', [ResetPassword::class, 'send'])->middleware('reset.ip.throttle')->name('reset.perform');

    Route::get('/change-password', [ChangePassword::class, 'show'])->middleware('guest')->name('change.password');
    Route::post('/change-password', [ChangePassword::class, 'update'])->middleware('guest')->name('change.perform');

    Route::get('/guest/contact-us', [InquiryController::class, 'create'])->name('guest.contactus.create');
    Route::post('/guest/contact-us', [InquiryController::class, 'store'])->middleware('message.ip.throttle')->name('guest.contactus.store');
  });

  Route::group(['middleware' => 'auth'], function () {

    Route::get('/2fa/challenge', [TwoFactorController::class, 'show'])->name('2fa.challenge.show');
    Route::post('/2fa/verify',   [TwoFactorController::class, 'verify'])->name('2fa.verify');
    Route::post('/2fa/resend',   [TwoFactorController::class, 'resend'])->name('2fa.resend');

    Route::group(['middleware' => 'two.factor'], function () {
      // Route::get('/2fa/revoke/{trusted_device}',   [TwoFactorController::class, 'revoke'])->name('2fa.revoke');
      Route::get('/user-profile', [ProfileController::class, 'show'])->name('user-profile');
      Route::post('/user-profile', [ProfileController::class, 'update'])->name('user-profile.perform');
      Route::get('/user-profile/{trusteddevice}', [ProfileController::class, 'revoke'])->name('user-profile.revoke');

      Route::get('/auth/contact-us', [InquiryController::class, 'create'])->name('auth.contactus.create');
      Route::post('/auth/contact-us', [InquiryController::class, 'store'])->middleware('message.ip.throttle')->name('auth.contactus.store');

      Route::group(['middleware' => 'first.login'], function () {
        Route::get('home', [HomeController::class, 'index'])->name('home');



        Route::resource('administrator/parameters', ParameterController::class, ['except' => ['show', 'create', 'edit', 'destroy']]);
        Route::resource('administrator/roles', RoleController::class, ['except' => ['show', 'create']]);
        Route::resource('administrator/users', UserController::class, ['except' => ['show', 'create', 'edit']]);
        Route::resource('administrator/systemlogs', SystemLogController::class, ['except' => ['create', 'show', 'store', 'edit', 'update', 'destroy']]);
        Route::resource('administrator/restrictedips', RestrictedIpController::class, ['except' => ['show', 'create', 'edit', 'update']]);
        Route::resource('administrator/holidays', HolidayController::class, ['except' => ['show', 'create']]);
        Route::resource('administrator/staffs', StaffController::class, ['except' => ['show', 'create', 'store']]);
        Route::resource('administrator/divisions', DivisionController::class, ['except' => ['show', 'create', 'store']]);

        Route::get('administrator/restrictedips/{restrictedip}/updatestatus', [RestrictedIpController::class, 'updatestatus'])->name('restrictedips.updatestatus');
        Route::get('administrator/divisions/{division}/switchstatus', [DivisionController::class, 'switchstatus'])->name('divisions.switchstatus');
        Route::get('administrator/staffs/{staff}/switchstatus', [StaffController::class, 'switchstatus'])->name('staffs.switchstatus');

        Route::post('administrator/roles/getroles', [RoleController::class, 'getroles'])->name('getroles');
        Route::post('administrator/users/getusers', [UserController::class, 'getusers'])->name('getusers');
        Route::post('administrator/systemlogs/getsystemlogs', [SystemlogController::class, 'getsystemlogs'])->name('getsystemlogs');
        Route::post('administrator/systemlogs/gethistory', [SystemlogController::class, 'gethistory'])->name('gethistory');
        Route::post('administrator/systemlogs/{tablename}/{rowid}', [SystemlogController::class, 'getmodellogs'])->name('getmodellogs');

        Route::post('administrator/rectrictedips/getrectrictedips', [RestrictedIpController::class, 'getrestrictedips'])->name('getrestrictedips');
        Route::post('administrator/parameters/getparameters', [ParameterController::class, 'getparameters'])->name('getparameters');
        Route::post('administrator/inquiries/getinquiries', [InquiryController::class, 'getinquiries'])->name('getinquiries');
        Route::post('administrator/holidays/getholidays', [HolidayController::class, 'getholidays'])->name('getholidays');
        Route::post('administrator/staffs/getstaffs', [StaffController::class, 'getstaffs'])->name('getstaffs');
        Route::post('administrator/divisions/getdivisions', [DivisionController::class, 'getdivisions'])->name('getdivisions');


        Route::get('administrator/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::put('administrator/inquiries/submit/{inquiry}', [InquiryController::class, 'submit'])->name('inquiries.submit');
        Route::post('administrator/inquiries/updatestatus', [InquiryController::class, 'updatestatus'])->name('inquiries.updatestatus');
      });
    });

    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
  });
});

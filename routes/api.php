<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\api\{
    AuthController,
    ForgotPasswordController,
    ProfileController,
    ExtraController,
    EventController,
    UserController,
    TipisterController
};




Route::get('paypal/payment/success', [UserController::class, 'paymentSuccess'])->name('paypal.success');
Route::get('paypal/payment/cancel', [UserController::class, 'paymentCancel'])->name('paypal.cancel');
//UserController

Route::post('home', [UserController::class, 'userdashboard'])->name('home');

//AuthController

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login'])->name('login');

//ForgotPasswordController

Route::post('sendotp', [ForgotPasswordController::class, 'sendotp']);
Route::post('verifyotp', [ForgotPasswordController::class, 'verifyotp']);
Route::post('resendotp', [ForgotPasswordController::class, 'resendotp']);
Route::post('resetpassword', [ForgotPasswordController::class, 'resetpassword']);

//ExtraController

Route::get('term-condition', [ExtraController::class, 'terms']);
Route::get('privacy-policy', [ExtraController::class, 'privacy']);
Route::get('about', [ExtraController::class, 'about']);
Route::get('getcountries', [ExtraController::class, 'getcountries']);

//TipisterController

Route::post('tipsterapprove', [TipisterController::class, 'tipsterapprove']);

Route::post('usertips', [UserController::class, 'usertips']);


Route::group(['middleware' => 'auth:sanctum'], function () {

    //AuthController
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    //UserController
    Route::post('usersubscription', [UserController::class, 'usersubscription']);
    Route::post('apply-for-tipster', [UserController::class, 'applyfortipster']);

    Route::post('subscription-store-duplicate', [UserController::class, 'subscriptionStoreduplicate'])->name('subscriptionStoreduplicate');


    Route::get('subscription', [UserController::class, 'subscription']);

    //TipisterController
    Route::post('storeTipstersubscription', [TipisterController::class, 'storeTipstersubscription']);
    Route::get('getTipstersubscription', [TipisterController::class, 'getTipstersubscription'])->name('getTipstersubscription');

    Route::post('createcompetition', [TipisterController::class, 'createcompetition']);
    Route::post('create-event', [TipisterController::class, 'createEvent']);
    Route::post('createEventtip', [TipisterController::class, 'createEventtip']);

    Route::get('get-event', [TipisterController::class, 'getevent']);
    Route::post('unlockaccess', [TipisterController::class, 'unlockaccess']);
    Route::get('getallevent', [TipisterController::class, 'getallevent']);
    Route::post('showtipisterprofile', [TipisterController::class, 'showprofile']);
    Route::post('updatetipisterprofile', [TipisterController::class, 'updateprofile']);
    Route::post('win-loss-tipistercount', [TipisterController::class, 'winlosstipsterCount']);
    Route::post('tipister-leaderboard-win', [TipisterController::class, 'tipister_leaderboard']);
    Route::post('delete-event', [TipisterController::class, 'deleteEvent']);

    //ExtraController

    Route::post('getadminevent', [ExtraController::class, 'getadminevent']);
    Route::get('getcategory', [ExtraController::class, 'category']);
    Route::post('gettips', [ExtraController::class, 'gettips']);
    Route::get('notification-count', [ExtraController::class, 'notification_count']);
    Route::get('notificationlist', [ExtraController::class, 'notificationlist']);
    Route::get('clearnotification', [ExtraController::class, 'clearnotification']);
    // Route::get('showuserprofile',[ExtraController::class,'showuserprofile']);
    Route::post('updatemyprofile', [ExtraController::class, 'updatemyprofile']);
    Route::delete('deleteaccount', [ExtraController::class, 'deleteaccount']);
    Route::post('changepassword', [ExtraController::class, 'changepassword']);
    Route::get('getcompetition', [ExtraController::class, 'getcompetition']);
    Route::post('getcompetitionWithevent', [ExtraController::class, 'getcompetitionWithevent']);

####################################################################################################
    Route::get('getcompetitionduplicate', [ExtraController::class, 'getcompetitionduplicate']);
    Route::post('getcompetitionWitheventduplicate', [ExtraController::class, 'getcompetitionWitheventduplicate']);
});

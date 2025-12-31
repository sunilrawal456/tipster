<?php
use Illuminate\Support\Facades\Route;
use Mews\Captcha\Facades\Captcha;
use App\Http\Controllers\Admin\{
    AuthController,
    PlanController,
    CategoryController,
    ExtraController,
    TipsController,
    SubscriptionController,
    TransactionController
};


    // Fallback route: If no other route matches, redirect the user to the login page.
        Route::fallback(function () {
            return redirect()->route('login');
        });

        // Authentication Routes handled by AuthController
        Route::controller(AuthController::class)->group(function(){

            // Show Admin Login Page
            Route::get('admin/login', 'index')->name('login');

            // Check Login Credentials 
            Route::post('logincheck', 'logincheck')->name('logincheck');

            // Logout 
            Route::post('logout', 'logout')->name('logout');
        });


        Route::group(['middleware'=>'auth'],function(){
        
            Route::controller(AuthController::class)->group(function(){
                Route::get('dashboard','dashboard')->name('dashboard');
            });
            
           
                        
            Route::prefix('admin')->group(function () {

                // ================= Category Routes =================
                Route::controller(CategoryController::class)->group(function () {
                    Route::get('category','category')->name('admin.category');
                    Route::match(['get','post'], 'categorycreate', 'categoryCreate')->name('admin.category.create');
                    Route::get('category-edit/{id}','categoryedit')->name('admin.category.edit');
                    Route::post('category-update/{id}','categoryupdate')->name('admin.category.update');
                    Route::delete('category-delete/{id}','categorydelete')->name('admin.category.delete');
                });


                // ================= Subscription Routes =================
                Route::controller(SubscriptionController::class)->group(function () {
                    Route::get('subscription','subscription')->name('admin.subscription');
                    Route::match(['get','post'], 'subscriptioncreate', 'subscriptioncreate')->name('admin.subscription.create');
                    Route::get('subscription-edit/{id}','subscriptionedit')->name('admin.subscription.edit');
                    Route::post('subscription-update/{id}','subscriptionupdate')->name('admin.subscription.update');
                    Route::delete('subscription-delete/{id}','subscriptiondelete')->name('admin.subscription.delete');
                });


                // ================= Tips Routes =================
                Route::controller(TipsController::class)->group(function () {
                    Route::get('tips','tips')->name('admin.tips');
                    Route::get('tips-edit/{id}','tipsedit')->name('admin.tipsedit');
                    Route::post('tips-update/{id}','tipseupdate')->name('admin.tipsupdate');
                    Route::delete('tips-delete/{id}','tipsdelete')->name('admin.tips.delete');
                });


                // ================= Transaction Routes =================
                Route::controller(TransactionController::class)->group(function () {
                    Route::get('transaction','index')->name('admin.transaction');
                });


                // ================= Extra Routes =================
                Route::controller(ExtraController::class)->group(function () {

                    Route::get('event','event')->name('admin.event');
                    Route::get('user','user')->name('admin.user');
                    Route::get('tipster','tipster')->name('admin.tipster');
                    Route::get('tipstedit/{id}','tipstedit')->name('admin.tipstedit');
                    Route::post('tipsterupdate/{id}','tipsterupdate')->name('admin.tipsterupdate');

                    Route::get('term','term')->name('admin.term');
                    Route::post('term-edit/{id}','termedit')->name('admin.term.edit');

                    Route::get('privacy','privacy')->name('admin.privacy');
                    Route::post('privacy-edit/{id}','privacyedit')->name('admin.privacy.edit');

                    Route::get('about','about')->name('admin.about');
                    Route::post('about-edit/{id}','aboutedit')->name('admin.about.edit');

                    Route::post('update-status','updateStatus')->name('event.updateStatus');

                    Route::get('tips-status','tipsterstatus')->name('admin.tipister.status');
                    Route::get('tips-approvestatus','tipapprovestatus')->name('admin.tipapprove.status');
                    Route::delete('tipisterDelete/{id}','tipisterDelete')->name('tipisterDelete');

                    Route::get('user-status','userstatus')->name('admin.user.status');
                    Route::delete('userDelete/{id}','userDelete')->name('userDelete');

                    Route::get('user-detail/{id}','userdetail')->name('userdetail');
                    Route::get('tipster-detail/{id}','tipsterdetail')->name('tipsterdetail');

                    Route::get('useractive-report','useractivereport')->name('admin.useractivereport');
                    Route::get('userainactive-report','userinactivereport')->name('admin.userinactivereport');

                    Route::get('top-spending-user','topspendinguser')->name('admin.topspendinguser');

                    Route::get('countries','countries')->name('admin.countries');
                    Route::delete('countries-delete/{id}','countriesdelete')->name('admin.country.delete');

                    Route::get('createevent','createevent')->name('admin.createevent');
                    Route::get('createevent-edit/{id}','createventedit')->name('admin.createventedit');
                    Route::post('createevent-update/{id}','createventupdate')->name('admin.createventupdate');
                    Route::get('createvent-list','createventlist')->name('admin.createventlist');
                    Route::post('storeevent','storeevent')->name('admin.storeevent');

                    Route::get('createtip','createtip')->name('admin.createtip');
                    Route::get('createtiplist','createtiplist')->name('admin.createtiplist');
                    Route::post('storecreatetip','storecreatetip')->name('admin.storecreatetip');
                    Route::get('editcreatetip/{id}','editcreatetip')->name('admin.editcreatetip');
                    Route::post('updatecreatetip/{id}','updatecreatetip')->name('admin.updatecreatetip');
                    Route::delete('tip-delete/{id}','tipdelete')->name('admin.tip.delete');

                   
                });

            });

        
       });


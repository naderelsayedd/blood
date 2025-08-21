<?php

use App\Http\Controllers\Backend\backendController;
use Illuminate\Support\Facades\Route;
//Route::get('show_invoice/{id}','Backend\InvoiceController@show_invoice')->name('show_invoice');
Route::group(['middleware'=>'guest','namespace'=>'Backend'],function() {
    Route::get('/login','usercontroller@login')->name('admin.login');
    Route::post('/login','usercontroller@auth_admin')->name('admin.auth');

    Route::post('/new_password','usercontroller@new_password')->name('new_password');
    Route::get('verify_email','usercontroller@verify_email')->name('admin.verify_email');
    Route::get('/verify_email/{id}/{token}','usercontroller@verify_email_post')->name('admin.verify_email_post');
    Route::get('/rest_password/{id}/{token}','usercontroller@rest_password')->name('rest_password');
    Route::get('/send_verify','usercontroller@send_verify')->name('send_verify');
    Route::post('/send_rest_password','usercontroller@send_rest_password')->name('send_rest_password');



});

Route::group(['middleware'=>'active_admin','namespace'=>'Backend' ,"prefix"=>"dashboard"],function() {
    Route::get('/logout','usercontroller@logout')->name('admin.logout');
    Route::get('/','Dashboard@dashboard')->name('dashboard');

    Route::get('my_profile','usercontroller@my_profile')->name('my_profile');
    Route::post('save_profile','usercontroller@save_profile')->name('save_profile');
    Route::post('update_image','usercontroller@update_image')->name('update_image');
    Route::post('save_image','backendController@editor_upload')->name('save_image');
        Route::resource('settings','settingController');
        Route::resource('news','NewsController');
        Route::resource('governorates','GovernorateController');
        Route::resource('bloods','BloodConteroolr');
        Route::resource('cities','CityControoler');
        Route::resource('transactions','TransactionController');
        Route::resource('contacts','ContactusController');
        Route::resource('departments','DepartmentController');
        Route::get("get_city","DepartmentController@get_city")->name("get_city");







});

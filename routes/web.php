<?php

use Illuminate\Support\Facades\Route;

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

Route::group(["middleware"=>"guest"],function (){
    Route::get("login_user",[App\Http\Controllers\HomeController::class, 'login'])->name("login_user");
    Route::post("login_use",[App\Http\Controllers\HomeController::class, 'post_login'])->name("post_login");

});
Route::group(["middleware"=>"auth"],function (){
    Route::get("update_user",[App\Http\Controllers\HomeController::class, 'update_user'])->name("update_user");

   Route::get("logoutuser",[App\Http\Controllers\HomeController::class, 'logoutuser'])->name("logoutuser");

  Route::post("update_account",[App\Http\Controllers\HomeController::class, 'update_account'])->name("update_account");


});


Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('userdonation', [App\Http\Controllers\HomeController::class, 'userdonation'])
    ->name('userdonation');
Route::post('userdonation_save', [App\Http\Controllers\HomeController::class, 'userdonation_save'])
    ->name('userdonation_save');

Route::get('/search', [App\Http\Controllers\HomeController::class, 'search'])->name('search');
Route::get('/contact_us', [App\Http\Controllers\HomeController::class, 'contact_us'])->name('contact_us');
Route::post('/contact_us/store', [App\Http\Controllers\HomeController::class, 'contact_us_store'])->name('contact_store');
Route::get('/news', [App\Http\Controllers\HomeController::class, 'news'])->name('news');
Route::get('/news/{id}', [App\Http\Controllers\HomeController::class, 'news_show'])->name('news.show_front');
Route::get('/get_city_user', [App\Http\Controllers\HomeController::class, 'get_city_user'])->name('get_city_user');
Auth::routes();


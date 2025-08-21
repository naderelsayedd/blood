<?php

namespace App\Providers;


use App\Models\Category;
use App\Models\Country;
use App\Models\News;
use App\Models\ReportReson;
use App\Models\Setting;
use App\Models\StaticPage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Mcamara\LaravelLocalization\LaravelLocalization;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        Schema::defaultStringLength('191');
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if(Schema::hasTable('settings')){
            view()->share('settings',Setting::first());
            view()->share('last_news',News::latest()->first());
        }


    }
}

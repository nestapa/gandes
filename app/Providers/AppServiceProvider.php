<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer(['includes.front.header', 'includes.front.footer', 'layouts.front'], function ($view) {
            $view->with('header_projects', \App\Models\Project::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(5)->get());
            $view->with('header_blogs', \App\Models\Blog::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(5)->get());
            $view->with('header_services', \App\Models\Service::whereNotNull('slug')->where('slug', '!=', '')->latest()->take(5)->get());
            $view->with('companyProfile', \App\Models\CompanyProfile::first());
        });
    }
}

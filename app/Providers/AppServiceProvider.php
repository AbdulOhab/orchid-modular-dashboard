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
        // Orchid facade aliases
        class_alias(\Orchid\Support\Facades\Orchid::class, 'Orchid');
        class_alias(\Orchid\Support\Facades\Alert::class, 'Alert');
        class_alias(\Orchid\Support\Facades\Dashboard::class, 'Dashboard');

        // Common Laravel facade aliases (removed in Laravel 13)
        class_alias(\Illuminate\Support\Facades\App::class, 'App');
        class_alias(\Illuminate\Support\Facades\Artisan::class, 'Artisan');
        class_alias(\Illuminate\Support\Facades\Auth::class, 'Auth');
        class_alias(\Illuminate\Support\Facades\Blade::class, 'Blade');
        class_alias(\Illuminate\Support\Facades\Cache::class, 'Cache');
        class_alias(\Illuminate\Support\Facades\Config::class, 'Config');
        class_alias(\Illuminate\Support\Facades\Crypt::class, 'Crypt');
        class_alias(\Illuminate\Support\Facades\DB::class, 'DB');
        class_alias(\Illuminate\Support\Facades\Event::class, 'Event');
        class_alias(\Illuminate\Support\Facades\File::class, 'File');
        class_alias(\Illuminate\Support\Facades\Gate::class, 'Gate');
        class_alias(\Illuminate\Support\Facades\Hash::class, 'Hash');
        class_alias(\Illuminate\Support\Facades\Http::class, 'Http');
        class_alias(\Illuminate\Support\Facades\Lang::class, 'Lang');
        class_alias(\Illuminate\Support\Facades\Log::class, 'Log');
        class_alias(\Illuminate\Support\Facades\Mail::class, 'Mail');
        class_alias(\Illuminate\Support\Facades\Notification::class, 'Notification');
        class_alias(\Illuminate\Support\Facades\Password::class, 'Password');
        class_alias(\Illuminate\Support\Facades\Queue::class, 'Queue');
        class_alias(\Illuminate\Support\Facades\Redirect::class, 'Redirect');
        class_alias(\Illuminate\Support\Facades\Request::class, 'Request');
        class_alias(\Illuminate\Support\Facades\Response::class, 'Response');
        class_alias(\Illuminate\Support\Facades\Route::class, 'Route');
        class_alias(\Illuminate\Support\Facades\Schema::class, 'Schema');
        class_alias(\Illuminate\Support\Facades\Session::class, 'Session');
        class_alias(\Illuminate\Support\Facades\Storage::class, 'Storage');
        class_alias(\Illuminate\Support\Facades\URL::class, 'URL');
        class_alias(\Illuminate\Support\Facades\Validator::class, 'Validator');
        class_alias(\Illuminate\Support\Facades\View::class, 'View');

        // Helper class aliases
        class_alias(\Illuminate\Support\Str::class, 'Str');
        class_alias(\Illuminate\Support\Arr::class, 'Arr');
        class_alias(\Illuminate\Support\Js::class, 'Js');

        // Package aliases
        class_alias(\Tabuna\Breadcrumbs\Breadcrumbs::class, 'Breadcrumbs');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

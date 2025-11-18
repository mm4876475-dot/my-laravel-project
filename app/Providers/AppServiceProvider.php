<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Section;
use Illuminate\Support\Facades\View;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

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
    // public function boot(): void
    // {
    //      View::share('sections', \App\Models\Section::all());
    // }
    public function boot(): void
{
    // ✅ جعل الأقسام متاحة في جميع الصفحات
    View::composer('*', function ($view) {
        $view->with('sections', Section::all());
    });

    // ✅ إنشاء مستخدم أدمن تلقائيًا إذا لم يكن موجودًا
    if (!User::where('email', 'yaser@gmail.com')->exists()) {
        User::create([
            'name' => 'yaser',
            'email' => 'yaser@gmail.com',
            'password' => Hash::make('1234560'),
            'role' => 'admin',
        ]);
    }
}



}

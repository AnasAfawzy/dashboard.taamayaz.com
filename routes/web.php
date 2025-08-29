<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\StageController;
use App\Http\Controllers\Admin\WhyUsController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\HeaderController;
use App\Http\Controllers\Admin\ParentController;
use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\InstructorController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {
        Route::get('/', function () {
            return redirect()->route('login');
        })->middleware('guest');
        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [LoginController::class, 'login'])->name('admin.login.post');

        Route::middleware(['isAdmin', 'auth', 'not_auth'])->as('admin.')->prefix('admin')->group(function () {
            //logout
            Route::get('logout', [LoginController::class, 'logout'])->name('logout');

            //dashboard
            Route::get('/home', [HomeController::class, 'index'])->name('home');

            Route::resource('instructors', InstructorController::class);
            Route::resource('courses', CourseController::class);
            Route::resource('stages', StageController::class);
            Route::resource('grades', GradeController::class);
            Route::resource('students', StudentController::class);
            Route::resource('parents', ParentController::class);
            Route::resource('services', ServiceController::class);
            Route::resource('companies', CompanyController::class);


            Route::get('setting/show', [SettingController::class, 'show'])->name('setting.show');
            Route::put('setting/update', [SettingController::class, 'update'])->name('setting.update');

            Route::get('header/show', [HeaderController::class, 'show'])->name('header.show');
            Route::put('header/update', [HeaderController::class, 'update'])->name('header.update');

            Route::get('why_us/show', [WhyUsController::class, 'show'])->name('why_us.show');
            Route::put('why_us/update', [WhyUsController::class, 'update'])->name('why_us.update');

            Route::get('about_us/show', [AboutUsController::class, 'show'])->name('about_us.show');
            Route::put('about_us/update', [AboutUsController::class, 'update'])->name('about_us.update');
        });
    }
);

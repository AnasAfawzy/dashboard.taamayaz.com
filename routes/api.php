<?php

use App\Http\Controllers\Api\WhyUsrController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GradeController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\Api\StageController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\LogoutController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PasswordController;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\InstructorController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\AboutUsController;
use App\Http\Controllers\Api\HeaderController;

// register
Route::post("/register", [RegisterController::class, 'register']);

// verify
Route::post('/verify', [RegisterController::class, 'verify']);
Route::post('/otp', [RegisterController::class, 'otp']);
//login
Route::post("/login", [LoginController::class, 'login']);
//forget-password
Route::post('/forget-password', [PasswordController::class, 'forgetPassword']);
//confirmationOtp
Route::post('/confirmation-otp', [PasswordController::class, 'confirmationOtp']);
//reset-password
Route::post('/reset-password', [PasswordController::class, 'resetPassword']);

Route::get('/stages', [StageController::class, 'index']);
Route::get('/grades', [GradeController::class, 'index']);

Route::get('/random_course', [CourseController::class, 'randomCourse']);
// instructor
Route::get('/instructors', [InstructorController::class, 'index']);
Route::get('/instructor/{id}', [InstructorController::class, 'show']);
Route::get('/most-instructors', [InstructorController::class, 'MostInstructors']);
Route::get('/our-instructors', [InstructorController::class, 'OurInstructors']);


Route::group(['middleware' => ['auth:sanctum']], function () {
    // user
    Route::get('/profile', [ProfileController::class, 'profile']);
    Route::post('/profile', [ProfileController::class, 'updateProfile']);
    Route::post('/change-password', [PasswordController::class, 'changePassword']);
    Route::post('/logout', [LogoutController::class, 'logout']);

    Route::get('/courses', [CourseController::class, 'index']);

    Route::get('/joint_course', [CourseController::class, 'joint_course']);
    Route::post('/payment_course/{id}', [CourseController::class, 'paymentCourse']);
});

Route::get('/callback', [CourseController::class, 'callback']);
Route::get('/setting', [SettingController::class, 'index']);
Route::get('/about_us', [AboutUsController::class, 'index']);

Route::get('/header', [HeaderController::class, 'index']);
Route::get('/why_us', [WhyUsrController::class, 'index']);


Route::get('/service', [ServiceController::class, 'index']);
Route::get('/companies', [CompanyController::class, 'index']);

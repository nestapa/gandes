<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/about', [HomeController::class, 'about'])->name('home.about');
Route::get('/service', [HomeController::class, 'service'])->name('home.service');
Route::get('/project', [HomeController::class, 'project'])->name('home.project');
Route::get('/blog', [HomeController::class, 'blog'])->name('home.blog');
Route::get('/blog/{slug}', [HomeController::class, 'singleBlog'])->name('home.single-blog');
Route::get('/project/{slug}', [HomeController::class, 'projectDetail'])->name('home.project-details');
Route::get('/service/{slug}', [HomeController::class, 'serviceDetail'])->name('home.service-details');
Route::post('/subscribe', [HomeController::class, 'subscribe'])->name('home.subscribe');
Route::get('/contact', [HomeController::class, 'contact'])->name('home.contact');
Route::post('/contact', [HomeController::class, 'storeContact'])->name('home.contact.store');

Route::get('/forgot-password', function () {
    return redirect()->back();
})->name('password.request')->middleware(['guest']);

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::put('/change-profile-avatar', [DashboardController::class, 'changeAvatar'])->name('change-profile-avatar');
    Route::delete('/remove-profile-avatar', [DashboardController::class, 'removeAvatar'])->name('remove-profile-avatar');

    Route::middleware(['can:admin'])->prefix('dashboard')->group(function () {
        Route::resources([
            'user' => UserController::class,
            'blog' => \App\Http\Controllers\BlogController::class,
            'project' => \App\Http\Controllers\ProjectController::class,
            'service' => \App\Http\Controllers\ServiceController::class,
            'company-profile' => \App\Http\Controllers\CompanyProfileController::class,
            'team' => \App\Http\Controllers\TeamController::class,
            'testimonial' => \App\Http\Controllers\TestimonialController::class,
            'contact' => \App\Http\Controllers\ContactController::class,
        ]);
    });
});

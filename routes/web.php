<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Admin\SurveyOfficerController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lang/{locale}', [\App\Http\Controllers\LocalizationController::class, 'switch'])->name('lang.switch');
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/category/{category:slug}', [HomeController::class, 'byCategory'])->name('category.show');
Route::get('/animals/{animal:slug}', [AnimalController::class, 'show'])->name('animals.show');
Route::post('/animals/{animal}/report', [AnimalController::class, 'report'])
    ->name('animals.report')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| User Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard')
    ->name('dashboard.')
    ->middleware(['auth', 'active'])
    ->group(function () {
        Route::get('/', [Dashboard\DashboardController::class, 'index'])->name('index');

        // Animal CRUD
        Route::get('/animals', [Dashboard\AnimalController::class, 'index'])->name('animals.index');
        Route::get('/animals/create', [Dashboard\AnimalController::class, 'create'])->name('animals.create');
        Route::post('/animals', [Dashboard\AnimalController::class, 'store'])->name('animals.store');
        Route::get('/animals/{animal}/edit', [Dashboard\AnimalController::class, 'edit'])->name('animals.edit');
        Route::put('/animals/{animal}', [Dashboard\AnimalController::class, 'update'])->name('animals.update');
        Route::delete('/animals/{animal}', [Dashboard\AnimalController::class, 'destroy'])->name('animals.destroy');

        // Image management
        Route::delete('/images/{image}', [Dashboard\ImageController::class, 'destroy'])->name('images.destroy');
    });

// Note: /dashboard is already handled by the dashboard prefix group above

/*
|--------------------------------------------------------------------------
| Farmers Routes (Survey Officers & Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'survey_officer'])->group(function () {
    Route::resource('farmers', FarmerController::class);
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        // /admin redirects to /admin/dashboard
        Route::get('/', fn() => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        // User management
        Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/ban', [Admin\UserController::class, 'ban'])->name('users.ban');
        Route::post('/users/{user}/unban', [Admin\UserController::class, 'unban'])->name('users.unban');
        Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

        // Animal management
        Route::get('/animals', [Admin\AnimalController::class, 'index'])->name('animals.index');
        Route::get('/animals/{animal}', [Admin\AnimalController::class, 'show'])->name('animals.show');
        Route::get('/animals/{animal}/edit', [Admin\AnimalController::class, 'edit'])->name('animals.edit');
        Route::put('/animals/{animal}', [Admin\AnimalController::class, 'update'])->name('animals.update');
        Route::post('/animals/{animal}/approve', [Admin\AnimalController::class, 'approve'])->name('animals.approve');
        Route::post('/animals/{animal}/reject', [Admin\AnimalController::class, 'reject'])->name('animals.reject');
        Route::delete('/animals/{animal}', [Admin\AnimalController::class, 'destroy'])->name('animals.destroy');

        // Category management
        Route::get('/categories', [Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [Admin\CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [Admin\CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

        // Reports
        Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/{report}/review', [Admin\ReportController::class, 'review'])->name('reports.review');
        Route::post('/reports/{report}/dismiss', [Admin\ReportController::class, 'dismiss'])->name('reports.dismiss');

        // Survey Officer management
        Route::get('/survey-officers', [Admin\SurveyOfficerController::class, 'index'])->name('survey_officers.index');
        Route::get('/survey-officers/create', [Admin\SurveyOfficerController::class, 'create'])->name('survey_officers.create');
        Route::post('/survey-officers', [Admin\SurveyOfficerController::class, 'store'])->name('survey_officers.store');
        Route::post('/survey-officers/{user}/ban', [Admin\SurveyOfficerController::class, 'ban'])->name('survey_officers.ban');
        Route::post('/survey-officers/{user}/unban', [Admin\SurveyOfficerController::class, 'unban'])->name('survey_officers.unban');
        Route::delete('/survey-officers/{user}', [Admin\SurveyOfficerController::class, 'destroy'])->name('survey_officers.destroy');
    });

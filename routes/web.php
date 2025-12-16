<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\HighlightController;
use App\Http\Controllers\AdminProfileController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::view('/', 'homepage')->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'register'])->name('signup.submit');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Role-based dashboards
    Route::get('/admindashboard', [DashboardController::class, 'adminIndex'])
        ->name('admindashboard');
    Route::get('/userdashboard', [DashboardController::class, 'userIndex'])
        ->name('userdashboard');

    // Other resources
    Route::resource('admin_profile', AdminProfileController::class)->names('admin_profile');
    Route::resource('participants', ParticipantController::class);
    Route::resource('teams', TeamController::class);
    Route::resource('events', EventController::class);
    Route::resource('highlights', HighlightController::class)->except(['index', 'show']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});


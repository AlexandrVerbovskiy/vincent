<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\UserController;
use App\Mail\UserEmailConfirmation;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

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
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('home')->middleware('approved');

Route::get('/test', function () {
    dd(User::with('role')->get()->toArray());
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/users/approve', [UserController::class, 'approve'])->name('user.approve');
    Route::delete('/users/delete/{user}', [UserController::class, 'delete'])->name('user.delete');
    Route::put('/users/approve/{user}', [UserController::class, 'adminApprove'])->name('user.admin.approve');
    Route::put('/users/role/update/{user}', [UserController::class, 'roleUpdate'])->name('user.role.update');

    Route::get('/admins/panel',[AdminController::class,'index'])->name('admin.index');
    Route::get('/admins/panel/users',[AdminController::class,'getUsers'])->name('admin.users');

    Route::post('/admins/create/user',[AdminController::class,'createUser'])->name('admin.create.user');
});

Route::get('/login/google', [SocialController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [SocialController::class, 'handleGoogleCallback']);

require __DIR__.'/auth.php';

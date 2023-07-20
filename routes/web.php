<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\Parties\PartyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\UserController;
use App\Mail\UserEmailConfirmation;
use App\Models\City;
use App\Models\Country;
use App\Models\Parties\Party;
use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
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

Route::get('/test', [PartyController::class, 'exportPartyExel']);

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/users/approve', [UserController::class, 'approve'])->name('user.approve');
    Route::get('/users/choose/role', [UserController::class, 'chooseRole'])->name('user.choose.role');
    Route::delete('/users/delete/{user}', [UserController::class, 'delete'])->name('user.delete');
    Route::put('/users/approve/{user}', [UserController::class, 'userActivation'])->name('user.admin.approve');
    Route::put('/users/not-approve/{user}', [UserController::class, 'userDeactivation'])->name('user.admin.not.approve');
    Route::put('/users/role/update/{user}', [AdminController::class, 'userRoleUpdate'])->name('user.role.update');

    Route::get('/admins/panel', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admins/panel/users', [AdminController::class, 'getUsers'])->name('admin.users');
    Route::post('/admins/create/user', [AdminController::class, 'createUser'])->name('admin.create.user');

    Route::post('/social/select/role/{user}', [SocialController::class, 'selectRole'])->name('social.select.role');

    Route::post('/mails/users/invitation', [MailController::class, 'sendInvitationForUsers'])->name('mail.users.invitation');

    Route::get('/party', [PartyController::class, 'index'])->name('party.index');
    Route::post('/party', [PartyController::class, 'store'])->name('party.store');

    Route::get('/party/export/excel',[PartyController::class,'exportPartyExel'])->name('export.party.excel');
    Route::get('/party/export/pdf',[PartyController::class,'exportPartyPdf'])->name('export.party.pdf');
});

Route::get('/login/google', [SocialController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [SocialController::class, 'handleGoogleCallback']);

// APi
Route::get('/cities', [CityController::class, 'index'])->name('cities.index');

require __DIR__ . '/auth.php';

<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\Parties\PartyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\UserController;
use App\Models\Parties\Party;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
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

    $searchValue = [
        'parties_template.name' => 'nep',
        'cities.name' => 'nep',
        'countries.name' => 'nep',
    ];

    $query = Party::join('countries', 'countries.id', '=', 'parties_template.country_id')
        ->join('cities', 'cities.id', '=', 'parties_template.city_id')
        ->join('streets', 'streets.id', '=', 'parties_template.street_id')
        ->select('parties_template.*', 'countries.name as country_name','cities.name as city_name','streets.name as street_name');

    if ($searchValue){
        foreach ($searchValue as $key => $value) {
            $query->where($key, 'like', '%' . $value . '%');
        }
    }

    $parties = $query->orderBy('name', 'asc')->paginate(15, ['*'], 'page', 1);

    dd($parties);
});

Route::get('/test2', function (Request $request) {
    dd($request->input());
});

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

    Route::post('/users/get', [AdminController::class, 'get'])->name('users.get');
    Route::get('/admins/panel', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admins/panel/users', [AdminController::class, 'getUsers'])->name('admin.users');
    Route::post('/admins/create/user', [AdminController::class, 'createUser'])->name('admin.create.user');

    Route::post('/social/select/role/{user}', [SocialController::class, 'selectRole'])->name('social.select.role');

    Route::post('/mails/users/invitation', [MailController::class, 'sendInvitationForUsers'])->name('mail.users.invitation');

    Route::get('/party', [PartyController::class, 'index'])->name('party.index');
    Route::put('/party/update/{party}', [PartyController::class, 'update'])->name('party.update');
    Route::delete('/party/{party}', [PartyController::class, 'delete'])->name('party.delete');
    Route::post('/party', [PartyController::class, 'store'])->name('party.store');
    Route::post('/party/get', [PartyController::class, 'get'])->name('party.get');

    Route::get('/party/export/excel', [PartyController::class, 'exportPartyExel'])->name('export.party.excel');
    Route::get('/user/export/excel', [UserController::class, 'exportUserToExel'])->name('export.user.excel');
});

Route::get('/login/google', [SocialController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [SocialController::class, 'handleGoogleCallback']);

// APi
Route::get('/cities', [CityController::class, 'index'])->name('cities.index');

require __DIR__ . '/auth.php';

<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\Parties\BuyerController;
use App\Http\Controllers\Parties\ConsigneeController;
use App\Http\Controllers\Parties\ExporterController;
use App\Http\Controllers\Parties\NotifyPartiController;
use App\Http\Controllers\Parties\PartyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\UserController;
use App\Models\City;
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
    $country = \App\Models\Country::inRandomOrder()->first();

    var_dump($country->id);

    $cityID = City::where('country_id', $country->id)->inRandomOrder()->first()->id;

    dd($cityID);
});

Route::get('/test2', function (Request $request) {
//    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
//
//// Выполняем TRUNCATE TABLE
//    DB::table('notify_parties')->truncate();
//
//// Включаем проверку внешних ключей
//    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // user
    Route::get('/users/approve', [UserController::class, 'approve'])->name('user.approve');
    Route::get('/users/choose/role', [UserController::class, 'chooseRole'])->name('user.choose.role');
    Route::delete('/users/delete/{user}', [UserController::class, 'delete'])->name('user.delete');
    Route::put('/users/approve/{user}', [UserController::class, 'userActivation'])->name('user.admin.approve');
    Route::put('/users/not-approve/{user}', [UserController::class, 'userDeactivation'])->name('user.admin.not.approve');
    Route::put('/users/role/update/{user}', [AdminController::class, 'userRoleUpdate'])->name('user.role.update');

    // admin
    Route::post('/users/get', [AdminController::class, 'get'])->name('users.get');
    Route::get('/admins/panel', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admins/panel/users', [AdminController::class, 'getUsers'])->name('admin.users');
    Route::post('/admins/create/user', [AdminController::class, 'createUser'])->name('admin.create.user');

    // social
    Route::post('/social/select/role/{user}', [SocialController::class, 'selectRole'])->name('social.select.role');

    // mail
    Route::post('/mails/users/invitation', [MailController::class, 'sendInvitationForUsers'])->name('mail.users.invitation');

    // party
    Route::get('/party', [PartyController::class, 'index'])->name('party.index');
    Route::put('/party/update/{party}', [PartyController::class, 'update'])->name('party.update');
    Route::delete('/party/{party}', [PartyController::class, 'delete'])->name('party.delete');
    Route::post('/party', [PartyController::class, 'store'])->name('party.store');
    Route::post('/party/get', [PartyController::class, 'get'])->name('party.get');

    // consignee
    Route::get('/consignee', [ConsigneeController::class, 'index'])->name('consignee.index');
    Route::put('/consignee/update/{consignee}', [ConsigneeController::class, 'update'])->name('consignee.update');
    Route::delete('/consignee/{consignee}', [ConsigneeController::class, 'delete'])->name('consignee.delete');
    Route::post('/consignee', [ConsigneeController::class, 'store'])->name('consignee.store');
    Route::post('/consignee/get', [ConsigneeController::class, 'get'])->name('consignee.get');

    // buyer
    Route::get('/buyers', [BuyerController::class, 'index'])->name('buyer.index');
    Route::post('/buyers/get', [BuyerController::class, 'get'])->name('buyer.get');
    Route::post('/buyers', [BuyerController::class, 'store'])->name('buyer.store');
    Route::put('/buyer/update/{buyer}', [BuyerController::class, 'update'])->name('buyer.update');
    Route::delete('/buyer/{buyer}', [BuyerController::class, 'delete'])->name('buyer.delete');

    // notify parti
    Route::get('/notify-parties', [NotifyPartiController::class, 'index'])->name('notify-parti.index');
    Route::get('/notify-parties/show/{notify_parti}', [NotifyPartiController::class, 'show'])->name('notify-parti.show');
    Route::post('/notify-parties/get', [NotifyPartiController::class, 'get'])->name('notify-parti.get');
    Route::post('/notify-parties', [NotifyPartiController::class, 'store'])->name('notify-parti.store');
    Route::put('/notify-parties/update/{notify_parti}', [NotifyPartiController::class, 'update'])->name('notify-parti.update');
    Route::delete('/notify-parties/{notify_parti}', [NotifyPartiController::class, 'delete'])->name('notify-parti.delete');

    // exporters
    Route::get('/exporters', [ExporterController::class, 'index'])->name('exporter.index');
    Route::get('/exporters/show/{exporter}', [ExporterController::class, 'show'])->name('exporter.show');
    Route::post('/exporters/get', [ExporterController::class, 'get'])->name('exporter.get');
    Route::post('/exporters', [ExporterController::class, 'store'])->name('exporter.store');
    Route::put('/exporters/update/{exporter}', [ExporterController::class, 'update'])->name('exporter.update');
    Route::delete('/exporters/{exporter}', [ExporterController::class, 'delete'])->name('exporter.delete');

    // export model
    Route::post('/exporters/export/excel', [ExporterController::class, 'exportToExcel'])->name('export.exporter.excel');
    Route::post('/consignee/export/excel', [ConsigneeController::class, 'exportToExcel'])->name('export.consignee.excel');
    Route::post('/notify-parti/export/excel', [NotifyPartiController::class, 'exportToExcel'])->name('export.notify-parti.excel');
    Route::post('/buyer/export/excel', [BuyerController::class, 'exportToExcel'])->name('export.buyer.excel');
    Route::post('/party/export/excel', [PartyController::class, 'exportPartyExcel'])->name('export.party.excel');
    Route::post('/user/export/excel', [UserController::class, 'exportUserToExel'])->name('export.user.excel');

});

// google auth
Route::get('/login/google', [SocialController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [SocialController::class, 'handleGoogleCallback']);

// APi
Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::get('/countries', [CountryController::class, 'get'])->name('countries.get');


require __DIR__ . '/auth.php';

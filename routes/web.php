<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\Parties\PartyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\UserController;
use App\Models\City;
use App\Models\Parties\Party;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
    $options = [
        "page" => 1,
        "rowsPerPage" => 15,
        "sortBy" => "id",
        "sortType" => "desc",
        "searchValue" => [
            "parties.code" => "test",
            "parties.name" => "test",
            "cities.name" => "test",
            "countries.name" => "test",
            "streets.name" => "test",
            "parties.email" => "test",
            "parties.sales_term" => "test"
        ],
        "checkBoxes" => []
    ];

    $query = Party::query();
    $query->with('types', 'country', 'city', 'streets');

//    if (!empty($options['searchValue'])) {
//
//        foreach ($options['searchValue'] as $column => $value) {
//            $query->orWhere($column,'LIKE',"%$value%");
//        }
//
//        if (!empty($options['checkBoxes'])) {
//            foreach ($options['checkBoxes'] as $column => $condition) {
//                if ($condition === true){
//                    $query->where("types.title",'LIKE',"%$column%");
//                }
//            }
//        }
//
//

    $query->whereHas('streets', function ($query) {
        $query->orderBy('name','desc');
    });

//    $query->whereHas('types', function ($query) {
//        $query->where('title', 'consignee');
//    });

//    $query->orderBy('countries.name', 'desc');

//    dd($query->paginate($options['rowsPerPage'], ['*'], 'page', $options['page'])->toArray());
    dd($query->first()->toArray());
});

Route::get('/test2', function () {


    $query = Party::query();
    $query->with('types', 'country', 'city', 'streets');

    if (!empty($options['searchValue'])) {

        foreach ($options['searchValue'] as $column => $value) {
            $query->orWhere($column,'LIKE',"%$value%");
        }

        if (!empty($options['checkBoxes'])) {
            foreach ($options['checkBoxes'] as $column => $condition) {
                if ($condition === true){
                    $query->where("types.title",'LIKE',"%$column%");
                }
            }
        }
    }


    $query->whereHas('country', function ($query) {
        $query->where('name', 'LIKE', '%nepal%');
    });

//    $query->whereHas('types', function ($query) {
//        $query->where('title', 'consignee');
//    });


    dd($query->paginate(5, ['*'], 'page', 1));
});

Route::get('/truncate', function (Request $request) {
//    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
//
//// Выполняем TRUNCATE TABLE
//    DB::table('parties')->truncate();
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
    Route::post('/admins/update/user/{user}', [AdminController::class, 'updateUser'])->name('admin.update.user');

    // social
    Route::post('/social/select/role/{user}', [SocialController::class, 'selectRole'])->name('social.select.role');

    // mail
    Route::post('/mails/users/invitation', [MailController::class, 'sendInvitationForUsers'])->name('mail.users.invitation');

    // party
    Route::get('/parties', [PartyController::class, 'index'])->name('party.index');
    Route::put('/parties/update/{party}', [PartyController::class, 'update'])->name('party.update');
    Route::delete('/parties/{party}', [PartyController::class, 'delete'])->name('party.delete');
    Route::post('/parties', [PartyController::class, 'store'])->name('party.store');
    Route::post('/parties/get', [PartyController::class, 'get'])->name('party.get');

    // export model
    Route::post('/parties/export/excel', [PartyController::class, 'exportToExcel'])->name('export.party.excel');
    Route::post('/user/export/excel', [UserController::class, 'exportUserToExel'])->name('export.user.excel');

});

// google auth
Route::get('/login/google', [SocialController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [SocialController::class, 'handleGoogleCallback']);

// APi
Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::get('/countries', [CountryController::class, 'get'])->name('countries.get');
Route::get('/types', [TypeController::class, 'index'])->name('types.get');

require __DIR__ . '/auth.php';

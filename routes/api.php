<?php

use App\Http\Controllers\CityController;
use App\Http\Controllers\CommodityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ModelController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\TransportCompanyController;
use App\Http\Controllers\TypeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/models', [ModelController::class, 'get'])->name('model.get');

Route::get('/transport-companies', [TransportCompanyController::class, 'get'])->name('companies.get');

Route::get('/cities', [CityController::class, 'index'])->name('cities.index');
Route::get('/cities/get', [CityController::class, 'get'])->name('city.get');
Route::get('/countries', [CountryController::class, 'get'])->name('countries.get');
Route::get('/types', [TypeController::class, 'index'])->name('types.get');
Route::get('/currencies', [CurrencyController::class, 'get'])->name('currency.get');
Route::get('/commodities', [CommodityController::class, 'get'])->name('commodity.get');
Route::get('/ports', [PortController::class, 'get'])->name('port.get');


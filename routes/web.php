<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\Invoices\CommercialInvoiceController;
use App\Http\Controllers\LogisticQuotes\LandTransportQuoteController;
use App\Http\Controllers\LogisticQuotes\ShippingLineQuoteController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\Orders\PurchaseOrderController;
use App\Http\Controllers\Orders\SaleOrderController;
use App\Http\Controllers\Parties\PartnerController;
use App\Http\Controllers\Parties\PartyController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Shipments\ShipmentController;
use App\Http\Controllers\API\ContractTermController;
use App\Http\Controllers\API\DocumentController;
use App\Http\Controllers\API\DocumentHeadingController;
use App\Http\Controllers\API\OtherTermController;
use App\Http\Controllers\API\PortController;
use App\Http\Controllers\API\VesselController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\UserController;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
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


Route::get('/truncate', function (Request $request) {
//    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
//
//// Выполняем TRUNCATE TABLE
//    DB::table('shipping_companies')->truncate();
//    DB::table('rate_informations')->truncate();
//    DB::table('commodities')->truncate();
//
//// Включаем проверку внешних ключей
//    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // profile
    Route::controller(ProfileController::class)->group(function (){
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });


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

    // partner
    Route::get('/partners', [PartnerController::class, 'index'])->name('partner.index');
    Route::post('/partners/get', [PartnerController::class, 'get'])->name('partner.get');
    Route::post('/partners', [PartnerController::class, 'store'])->name('partner.store');
    Route::post('/partners/update/{partner}', [PartnerController::class, 'update'])->name('partner.update');
    Route::delete('/partners/{partner}', [PartnerController::class, 'delete'])->name('partner.delete');

    // party
    Route::get('/parties', [PartyController::class, 'index'])->name('party.index');
    Route::post('/parties/update/{party}', [PartyController::class, 'update'])->name('party.update');
    Route::delete('/parties/{party}', [PartyController::class, 'delete'])->name('party.delete');
    Route::post('/parties', [PartyController::class, 'store'])->name('party.store');
    Route::post('/parties/get', [PartyController::class, 'get'])->name('party.get');

    // product
    Route::get('/products', [ProductController::class, 'index'])->name('product.index');
    Route::post('/products/get', [ProductController::class, 'get'])->name('product.get');
    Route::post('/products', [ProductController::class, 'store'])->name('product.store');
    Route::delete('/products/{product}', [ProductController::class, 'delete'])->name('product.delete');
    Route::post('/products/update/{product}', [ProductController::class, 'update'])->name('product.update');

    // land transport quote
    Route::get('/land-transport-quote', [LandTransportQuoteController::class, 'index'])->name('land.transport.quote.index');
    Route::post('/land-transport-quote/get', [LandTransportQuoteController::class, 'get'])->name('land.transport.quote.get');
    Route::post('/land-transport-quote', [LandTransportQuoteController::class, 'store'])->name('land.transport.quote.store');
    Route::delete('/land-transport-quote/{landTransportQuote}', [LandTransportQuoteController::class, 'delete'])->name('land.transport.quote.delete');
    Route::post('/land-transport-quote/update/{landTransportQuote}', [LandTransportQuoteController::class, 'update'])->name('land.transport.quote.update');
    Route::post('/land-transport-quote/import', [LandTransportQuoteController::class, 'import'])->name('land.transport.quote.import');

    // shipping line quote
    Route::get('/shipping-line-quotes', [ShippingLineQuoteController::class, 'index'])->name('shipping.line.quote.index');
    Route::post('/shipping-line-quotes/get', [ShippingLineQuoteController::class, 'get'])->name('shipping.line.quote.get');
    Route::post('/shipping-line-quotes', [ShippingLineQuoteController::class, 'store'])->name('shipping.line.quote.store');
    Route::delete('/shipping-line-quotes/{shippingLine}', [ShippingLineQuoteController::class, 'delete'])->name('shipping.line.quote.delete');
    Route::post('/shipping-line-quotes/update/{shippingLine}', [ShippingLineQuoteController::class, 'update'])->name('shipping.line.quote.update');
    Route::post('/shipping-line-quotes/import', [ShippingLineQuoteController::class, 'import'])->name('shipping.line.quote.import');

    // sale order
    Route::get('/sale-orders', [SaleOrderController::class, 'index'])->name('sale.order.index');
    Route::post('/sale-orders/get', [SaleOrderController::class, 'get'])->name('sale.order.get');
    Route::post('/sale-orders', [SaleOrderController::class, 'store'])->name('sale.order.store');
    Route::delete('/sale-orders/{saleOrder}', [SaleOrderController::class, 'delete'])->name('sale.order.delete');
    Route::post('/sale-orders/update/{saleOrder}', [SaleOrderController::class, 'update'])->name('sale.order.update');
    Route::get('/sale-orders/export/pdf/{saleOrder}', [SaleOrderController::class, 'exportToPdf'])->name('sale.order.export.pdf');
    Route::delete('/delete/sale-order/quality-photo/{saleOrder}', [SaleOrderController::class, 'deleteQualityPhoto'])->name('sale.order.delete.quality.photo');

    // purchase order
    Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])->name('purchase.order.index');
    Route::post('/purchase/get', [PurchaseOrderController::class, 'get'])->name('purchase.order.get');
    Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])->name('purchase.order.store');
    Route::delete('/purchase-orders/{purchaseOrder}', [PurchaseOrderController::class, 'delete'])->name('purchase.order.delete');
    Route::post('/purchase-orders/update/{purchaseOrder}', [PurchaseOrderController::class, 'update'])->name('purchase.order.update');
    Route::get('/purchase-orders/export/pdf/{purchaseOrder}', [PurchaseOrderController::class, 'exportToPdf'])->name('purchase.order.export.pdf');

    // shipment
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipment.index');
    Route::post('/shipments/get', [ShipmentController::class, 'get'])->name('shipment.get');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipment.store');
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'delete'])->name('shipment.delete');
    Route::post('/shipments/update/{shipment}', [ShipmentController::class, 'update'])->name('shipment.update');

    //commercial invoice
    Route::controller(CommercialInvoiceController::class)->group(function (){
        Route::get('/commercial-invoices', 'index')->name('commercial.invoice.index');
        Route::post('/commercial-invoices/get',  'get')->name('commercial.invoice.get');
        Route::post('/commercial-invoices', 'store')->name('commercial.invoice.store');
        Route::delete('/commercial-invoices/{commercialInvoice}', 'delete')->name('commercial.invoice.delete');
        Route::post('/commercial-invoices/update/{commercialInvoice}', 'update')->name('commercial.invoice.update');
//        Route::delete('/delete/sale-order/quality-photo/{saleOrder}', 'deleteQualityPhoto')->name('sale.order.delete.quality.photo');
    });

    // export model
    Route::post('/parties/export/excel', [PartyController::class, 'exportToExcel'])->name('export.party.excel');
    Route::post('/partners/export/excel', [PartnerController::class, 'exportToExcel'])->name('export.partner.excel');
    Route::post('/user/export/excel', [UserController::class, 'exportToExcel'])->name('export.user.excel');
    Route::post('/products/export/excel', [ProductController::class, 'exportToExcel'])->name('export.product.excel');
    Route::post('/land-transport-quote/export/excel', [LandTransportQuoteController::class, 'exportToExcel'])->name('land.transport.quote.excel');
    Route::post('/shipping-line-quotes/export/excel', [ShippingLineQuoteController::class, 'exportToExcel'])->name('shipping.line.quote.excel');
    Route::post('/sale-orders/export/excel', [SaleOrderController::class, 'exportToExcel'])->name('sale.order.excel');
    Route::post('/purchase-orders/export/excel', [PurchaseOrderController::class, 'exportToExcel'])->name('purchase.order.excel');
    Route::post('/shipments/export/excel', [ShipmentController::class, 'exportToExcel'])->name('shipment.excel');
    Route::post('/commercial-invoices/export/excel', [CommercialInvoiceController::class, 'exportToExcel'])->name('commercial.invoice.excel');


    // other
    //import
    Route::post('/import/get-headers-excel', [ImportController::class, 'getHeadersExcel'])->name('get.headers.excel');

    // file
    Route::get('/download/file', [FileController::class, 'download'])->name('file.download');
    Route::delete('/delete/file/{attachment}', [FileController::class, 'delete'])->name('file.delete');

    //  # Snippets #

    //API v1
    Route::prefix('v1')->group(function () {
        //ShippingLineQuoteController
        Route::controller(ShippingLineQuoteController::class)->group(function (){
            Route::post('/shipping-line-quotes/get-matches','getMatches')->name('v1.shipping.line.quote.get.matches');
        });
        //DocumentController
        Route::controller(DocumentController::class)->group(function (){
            Route::post('/documents','store')->name('v1.document.store');
            Route::put('/documents/update/{document}','update')->name('v1.document.update');
            Route::delete('/documents/delete','delete')->name('v1.document.delete');
        });

        //VesselController
        Route::controller(VesselController::class)->group(function (){
            Route::post('/vessels','store')->name('v1.vessel.store');
            Route::put('/vessels/update/{vesselCodeLiner}','update')->name('v1.vessel.update');
            Route::delete('/vessels/delete','delete')->name('v1.vessel.delete');
        });

        //OtherTermController
        Route::controller(OtherTermController::class)->group(function (){
            Route::post('/other-terms','store')->name('v1.other.term.store');
            Route::put('/other-terms/update/{otherTerm}','update')->name('v1.other.term.update');
            Route::delete('/other-terms/delete','delete')->name('v1.other.term.delete');
        });

        //PortController
        Route::controller(PortController::class)->group(function (){
            Route::post('/ports','store')->name('v1.port.store');
            Route::put('/ports/update/{port}','update')->name('v1.port.update');
            Route::delete('/ports/delete','delete')->name('v1.port.delete');
        });

        //ContractTermController
        Route::controller(ContractTermController::class)->group(function (){
            Route::post('/contract-terms','store')->name('v1.contract.term.store');
            Route::put('/contract-terms/update/{contractTerm}','update')->name('v1.contract.term.update');
            Route::delete('/contract-terms/delete','delete')->name('v1.contract.term.delete');
        });

        //DocumentHeadingController
        Route::controller(DocumentHeadingController::class)->group(function (){
            Route::post('/document-headings','store')->name('v1.document.heading.store');
            Route::put('/document-headings/update/{documentTitle}','update')->name('v1.document.heading.update');
            Route::delete('/document-headings/delete','delete')->name('v1.document.heading.delete');
        });
    });
});

// google auth
Route::get('/login/google', [SocialController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [SocialController::class, 'handleGoogleCallback']);


require __DIR__ . '/auth.php';
//
//Route::get('/test', function () {
//
//});

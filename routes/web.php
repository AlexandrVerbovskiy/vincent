<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\API\BankController;
use App\Http\Controllers\API\ContainerController;
use App\Http\Controllers\API\ContractTermController;
use App\Http\Controllers\API\DocumentController;
use App\Http\Controllers\API\DocumentHeadingController;
use App\Http\Controllers\API\IncotermController;
use App\Http\Controllers\API\OtherTermController;
use App\Http\Controllers\API\PackingController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\PaymentTermController;
use App\Http\Controllers\API\PaymentTypeController;
use App\Http\Controllers\API\PortController;
use App\Http\Controllers\API\TypeOfCommodityController;
use App\Http\Controllers\API\VesselController;
use App\Http\Controllers\Certificates\BeneficiaryCertificateController;
use App\Http\Controllers\Certificates\LetterCreditController;
use App\Http\Controllers\Certificates\MoistureCertificateController;
use App\Http\Controllers\Certificates\NonWoodCertificateController;
use App\Http\Controllers\Certificates\NoRadiationCertificateController;
use App\Http\Controllers\Certificates\OriginCertificateController;
use App\Http\Controllers\Certificates\QuantityAndQualityCertificateController;
use App\Http\Controllers\Certificates\SanitationCertificateController;
use App\Http\Controllers\Certificates\ShippingLineCertificateController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\Invoices\CommercialInvoiceController;
use App\Http\Controllers\Invoices\ProformaInvoiceController;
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
use App\Http\Controllers\SocialController;
use App\Http\Controllers\UserController;
use App\Models\Certificates\CommercialInvoiceCertificate;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Http;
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
})->name('home')->middleware(['approved', 'hasRole']);


Route::get('/download/certificate/docx/{commercialInvoiceCertificate}', function (CommercialInvoiceCertificate $commercialInvoiceCertificate){
    return Inertia::render('Download/CertificateDownload',['url'=> $commercialInvoiceCertificate->docx_url]);
});

Route::middleware('auth')->group(function () {
    // profile
    Route::controller(ProfileController::class)->middleware('hasRole')->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // User
    Route::controller(UserController::class)->group(function () {
        Route::get('/users/approve', 'approve')->name('user.approve');
        Route::get('/users/choose/role', 'chooseRole')->name('user.choose.role');
        Route::delete('/users/delete/{user}', 'delete')->name('user.delete');
        Route::put('/users/approve/{user}', 'userActivation')->name('user.admin.approve');
        Route::put('/users/not-approve/{user}', 'userDeactivation')->name('user.admin.not.approve');
        Route::put('/users/role/update/{user}', 'userRoleUpdate')->name('user.role.update');
        Route::post('/user/export/excel', 'exportToExcel')->name('export.user.excel');
    });

    // Admin
    Route::controller(AdminController::class)->group(function () {
        Route::post('/users/get', 'get')->name('users.get');
        Route::get('/admins/panel', 'index')->name('admin.index');
        Route::get('/admins/panel/users', 'getUsers')->name('admin.users');
        Route::post('/admins/create/user', 'createUser')->name('admin.create.user');
        Route::post('/admins/update/user/{user}', 'updateUser')->name('admin.update.user');
    });

    // Social
    Route::controller(SocialController::class)->group(function () {
        Route::post('/social/select/role/{user}', 'selectRole')->name('social.select.role');
    });

    // Mail
    Route::controller(MailController::class)->group(function () {
        Route::post('/mails/users/invitation', 'sendInvitationForUsers')->name('mail.users.invitation');
        Route::post('/mails/certificates', 'shareCertificates')->name('mail.share.certificate');
    });

    // Partner
    Route::controller(PartnerController::class)->group(function () {
        Route::get('/partners', 'index')->name('partner.index');
        Route::post('/partners/get', 'get')->name('partner.get');
        Route::post('/partners', 'store')->name('partner.store');
        Route::post('/partners/update/{partner}', 'update')->name('partner.update');
        Route::delete('/partners/{partner}', 'delete')->name('partner.delete');
        Route::post('/partners/export/excel', 'exportToExcel')->name('export.partner.excel');
    });

    // Party
    Route::controller(PartyController::class)->group(function () {
        Route::get('/parties', 'index')->name('party.index');
        Route::post('/parties/update/{party}', 'update')->name('party.update');
        Route::delete('/parties/{party}', 'delete')->name('party.delete');
        Route::post('/parties', 'store')->name('party.store');
        Route::post('/parties/get', 'get')->name('party.get');
        Route::post('/parties/export/excel', 'exportToExcel')->name('export.party.excel');
    });

    // Product
    Route::controller(ProductController::class)->group(function () {
        Route::get('/products', 'index')->name('product.index');
        Route::post('/products/get', 'get')->name('product.get');
        Route::post('/products', 'store')->name('product.store');
        Route::delete('/products/{product}', 'delete')->name('product.delete');
        Route::post('/products/update/{product}', 'update')->name('product.update');
        Route::post('/products/export/excel', 'exportToExcel')->name('export.product.excel');
    });

    // Land Transport Quote
    Route::controller(LandTransportQuoteController::class)->group(function () {
        Route::get('/land-transport-quote', 'index')->name('land.transport.quote.index');
        Route::post('/land-transport-quote/get', 'get')->name('land.transport.quote.get');
        Route::post('/land-transport-quote', 'store')->name('land.transport.quote.store');
        Route::delete('/land-transport-quote/{landTransportQuote}', 'delete')->name('land.transport.quote.delete');
        Route::post('/land-transport-quote/update/{landTransportQuote}', 'update')->name('land.transport.quote.update');
        Route::post('/land-transport-quote/import', 'import')->name('land.transport.quote.import');
        Route::post('/land-transport-quote/export/excel', 'exportToExcel')->name('land.transport.quote.excel');
    });

    // Shipping Line Quote
    Route::controller(ShippingLineQuoteController::class)->group(function () {
        Route::get('/shipping-line-quotes', 'index')->name('shipping.line.quote.index');
        Route::post('/shipping-line-quotes/get', 'get')->name('shipping.line.quote.get');
        Route::post('/shipping-line-quotes', 'store')->name('shipping.line.quote.store');
        Route::delete('/shipping-line-quotes/{shippingLine}', 'delete')->name('shipping.line.quote.delete');
        Route::post('/shipping-line-quotes/update/{shippingLine}', 'update')->name('shipping.line.quote.update');
        Route::post('/shipping-line-quotes/import', 'import')->name('shipping.line.quote.import');
        Route::post('/shipping-line-quotes/export/excel', 'exportToExcel')->name('shipping.line.quote.excel');
    });

    // Sale Order
    Route::controller(SaleOrderController::class)->group(function () {
        Route::get('/sale-orders', 'index')->name('sale.order.index');
        Route::post('/sale-orders/get', 'get')->name('sale.order.get');
        Route::post('/sale-orders', 'store')->name('sale.order.store');
        Route::delete('/sale-orders/{saleOrder}', 'delete')->name('sale.order.delete');
        Route::post('/sale-orders/update/{saleOrder}', 'update')->name('sale.order.update');
        Route::get('/sale-orders/export/pdf/{saleOrder}', 'exportToPdf')->name('sale.order.export.pdf');
        Route::delete('/delete/sale-order/quality-photo/{saleOrder}', 'deleteQualityPhoto')->name('sale.order.delete.quality.photo');
        Route::post('/sale-orders/export/excel', 'exportToExcel')->name('sale.order.excel');
    });

    // Purchase Order
    Route::controller(PurchaseOrderController::class)->group(function () {
        Route::get('/purchase-orders', 'index')->name('purchase.order.index');
        Route::post('/purchase/get', 'get')->name('purchase.order.get');
        Route::post('/purchase-orders', 'store')->name('purchase.order.store');
        Route::delete('/purchase-orders/{purchaseOrder}', 'delete')->name('purchase.order.delete');
        Route::post('/purchase-orders/update/{purchaseOrder}', 'update')->name('purchase.order.update');
        Route::get('/purchase-orders/export/pdf/{purchaseOrder}', 'exportToPdf')->name('purchase.order.export.pdf');
        Route::post('/purchase-orders/export/excel', 'exportToExcel')->name('purchase.order.excel');
    });

    // Shipment
    Route::controller(ShipmentController::class)->group(function () {
        Route::get('/shipments', 'index')->name('shipment.index');
        Route::post('/shipments/get', 'get')->name('shipment.get');
        Route::post('/shipments', 'store')->name('shipment.store');
        Route::delete('/shipments/{shipment}', 'delete')->name('shipment.delete');
        Route::post('/shipments/update/{shipment}', 'update')->name('shipment.update');
        Route::post('/shipments/export/excel', 'exportToExcel')->name('shipment.excel');
    });

    // Proforma invoice
    Route::controller(ProformaInvoiceController::class)->group(function () {
        Route::get('/proforma-invoices', 'index')->name('proforma.invoice.index');
        Route::post('/proforma-invoices/get', 'get')->name('proforma.invoice.get');
        Route::post('/proforma-invoices', 'store')->name('proforma.invoice.store');
        Route::delete('/proforma-invoices/{proformaInvoice}', 'delete')->name('proforma.invoice.delete');
        Route::post('/proforma-invoices/update/{proformaInvoice}', 'update')->name('proforma.invoice.update');
        Route::post('/proforma-invoices/export/list/excel', 'exportToListExcel')->name('proforma.invoice.list.excel');
        Route::get('/proforma-invoices/export/pdf/{proformaInvoice}', 'exportToPdf')->name('proforma.invoice.export.pdf');
        Route::get('/proforma-invoices/export/excel/{proformaInvoice}', 'exportToExcel')->name('proforma.invoice.export.excel');
        Route::get('/proforma-invoices/preview/{proformaInvoice}', 'preview')->name('proforma.invoice.preview');
    });

    //commercial invoice
    Route::controller(CommercialInvoiceController::class)->group(function () {
        Route::get('/commercial-invoices', 'index')->name('commercial.invoice.index');
        Route::post('/commercial-invoices/get', 'get')->name('commercial.invoice.get');
        Route::post('/commercial-invoices', 'store')->name('commercial.invoice.store');
        Route::delete('/commercial-invoices/{commercialInvoice}', 'delete')->name('commercial.invoice.delete');
        Route::post('/commercial-invoices/update/{commercialInvoice}', 'update')->name('commercial.invoice.update');
        Route::post('/commercial-invoices/export/list/excel', 'exportToListExcel')->name('commercial.invoice.list.excel');
        Route::get('/commercial-invoices/export/pdf/{commercialInvoice}', 'exportToPdf')->name('commercial.invoice.export.pdf');
        Route::get('/commercial-invoices/export/excel/{commercialInvoice}', 'exportToExcel')->name('commercial.invoice.export.excel');

        Route::post('/commercial-invoices/certificates/generate/{commercialInvoice}', 'generateCertificates')->name('commercial.invoice.certificate.generate');
        Route::delete('/commercial-invoices/certificates/delete/{commercialInvoiceCertificate}', 'deleteCertificate')->name('commercial.invoice.certificate.delete');
        Route::get('/commercial-invoices/certificates/get/{commercialInvoice}', 'getCertificates')->name('commercial.invoice.certificate.get');
        Route::get('/commercial-invoices/lc/get/{commercialInvoice}', 'getLc')->name('commercial.invoice.lc.get');
        Route::get('/commercial-invoices/preview/{commercialInvoice}', 'preview')->name('commercial.invoice.preview');

    });

    //No Radiation Certificate
    Route::controller(NoRadiationCertificateController::class)->group(function () {
        Route::get('/no-radiation-certificates/preview/{noRadiationCertificate}', 'preview')->name('no.radiation.certificate.preview');
        Route::get('/no-radiation-certificates', 'index')->name('no.radiation.certificate.index');
        Route::post('/no-radiation-certificates/get', 'get')->name('no.radiation.certificate.get');
        Route::post('/no-radiation-certificates', 'store')->name('no.radiation.certificate.store');
        Route::delete('/no-radiation-certificates/{noRadiationCertificate}', 'delete')->name('no.radiation.certificate.delete');
        Route::post('/no-radiation-certificates/update/{noRadiationCertificate}', 'update')->name('no.radiation.certificate.update');

//        Route::get('/no-radiation-certificates/export/pdf/{noRadiationCertificate}', 'exportToPdf')->name('no.radiation.certificate.export.pdf');
//        Route::get('/no-radiation-certificates/export/docx/{noRadiationCertificate}', 'exportToDocx')->name('no.radiation.certificate.export.docx');
    });

    //Beneficiary Certificate
    Route::controller(BeneficiaryCertificateController::class)->group(function () {
        Route::get('/beneficiary-certificates/preview/{beneficiaryCertificate}', 'preview')->name('beneficiary.certificate.preview');
        Route::get('/beneficiary-certificates', 'index')->name('beneficiary.certificate.index');
        Route::post('/beneficiary-certificates/get', 'get')->name('beneficiary.certificate.get');
        Route::post('/beneficiary-certificates', 'store')->name('beneficiary.certificate.store');
        Route::delete('/beneficiary-certificates/{beneficiaryCertificate}', 'delete')->name('beneficiary.certificate.delete');
        Route::post('/beneficiary-certificates/update/{beneficiaryCertificate}', 'update')->name('beneficiary.certificate.update');
    });

    //Origin Certificate
    Route::controller(OriginCertificateController::class)->group(function () {
        Route::get('/origin-certificates/preview/{originCertificate}', 'preview')->name('origin.certificate.preview');
        Route::get('/origin-certificates', 'index')->name('origin.certificate.index');
        Route::post('/origin-certificates/get', 'get')->name('origin.certificate.get');
        Route::post('/origin-certificates', 'store')->name('origin.certificate.store');
        Route::delete('/origin-certificates/{originCertificate}', 'delete')->name('origin.certificate.delete');
        Route::post('/origin-certificates/update/{originCertificate}', 'update')->name('origin.certificate.update');
    });

    //Sanitation Certificate
    Route::controller(SanitationCertificateController::class)->group(function () {
        Route::get('/sanitation-certificates/preview/{sanitationCertificate}', 'preview')->name('sanitation.certificate.preview');
        Route::get('/sanitation-certificates', 'index')->name('sanitation.certificate.index');
        Route::post('/sanitation-certificates/get', 'get')->name('sanitation.certificate.get');
        Route::post('/sanitation-certificates', 'store')->name('sanitation.certificate.store');
        Route::delete('/sanitation-certificates/{sanitationCertificate}', 'delete')->name('sanitation.certificate.delete');
        Route::post('/sanitation-certificates/update/{sanitationCertificate}', 'update')->name('sanitation.certificate.update');
    });

    //Non Wood Certificate
    Route::controller(NonWoodCertificateController::class)->group(function () {
        Route::get('/non-wood-certificates/preview/{nonWoodCertificate}', 'preview')->name('non.wood.certificate.preview');
        Route::get('/non-wood-certificates', 'index')->name('non.wood.certificate.index');
        Route::post('/non-wood-certificates/get', 'get')->name('non.wood.certificate.get');
        Route::post('/non-wood-certificates', 'store')->name('non.wood.certificate.store');
        Route::delete('/non-wood-certificates/{nonWoodCertificate}', 'delete')->name('non.wood.certificate.delete');
        Route::post('/non-wood-certificates/update/{nonWoodCertificate}', 'update')->name('non.wood.certificate.update');
    });

    //Moisture Certificate
    Route::controller(MoistureCertificateController::class)->group(function () {
        Route::get('/moisture-certificates/preview/{moistureCertificate}', 'preview')->name('moisture.certificate.preview');
        Route::get('/moisture-certificates', 'index')->name('moisture.certificate.index');
        Route::post('/moisture-certificates/get', 'get')->name('moisture.certificate.get');
        Route::post('/moisture-certificates', 'store')->name('moisture.certificate.store');
        Route::delete('/moisture-certificates/{moistureCertificate}', 'delete')->name('moisture.certificate.delete');
        Route::post('/moisture-certificates/update/{moistureCertificate}', 'update')->name('moisture.certificate.update');
    });

    //Shipping Line Certificate
    Route::controller(ShippingLineCertificateController::class)->group(function () {
        Route::get('/shipping-line-certificates/preview/{shippingLineCertificate}', 'preview')->name('shipping.line.certificate.preview');
        Route::get('/shipping-line-certificates', 'index')->name('shipping.line.certificate.index');
        Route::post('/shipping-line-certificates/get', 'get')->name('shipping.line.certificate.get');
        Route::post('/shipping-line-certificates', 'store')->name('shipping.line.certificate.store');
        Route::delete('/shipping-line-certificates/{shippingLineCertificate}', 'delete')->name('shipping.line.certificate.delete');
        Route::post('/shipping-line-certificates/update/{shippingLineCertificate}', 'update')->name('shipping.line.certificate.update');
    });

    //Quantity And Quality Certificate
    Route::controller(QuantityAndQualityCertificateController::class)->group(function () {
        Route::get('/quantity-and-quality-certificates/preview/{quantityAndQualityCertificate}', 'preview')->name('quantity.and.quality.certificate.preview');
        Route::get('/quantity-and-quality-certificates', 'index')->name('quantity.and.quality.certificate.index');
        Route::post('/quantity-and-quality-certificates/get', 'get')->name('quantity.and.quality.certificate.get');
        Route::post('/quantity-and-quality-certificates', 'store')->name('quantity.and.quality.certificate.store');
        Route::delete('/quantity-and-quality-certificates/{quantityAndQualityCertificate}', 'delete')->name('quantity.and.quality.certificate.delete');
        Route::post('/quantity-and-quality-certificates/update/{quantityAndQualityCertificate}', 'update')->name('quantity.and.quality.certificate.update');
    });

    // Import
    Route::controller(ImportController::class)->group(function () {
        Route::post('/import/get-headers-excel', 'getHeadersExcel')->name('get.headers.excel');
    });

    // File
    Route::controller(FileController::class)->group(function () {
        Route::get('/download/file', 'download')->name('file.download');
        Route::delete('/delete/file/{attachment}', 'delete')->name('file.delete');
    });

    // Letter Credit
    Route::controller(LetterCreditController::class)->group(function () {
        Route::post('/lc/store', 'store')->name('lc.store');
        Route::delete('/lc/delete/{letterCredit}', 'delete')->name('lc.delete');
    });

    //API v1
    Route::prefix('v1')->group(function () {
        ## Snippets ##

        //ShippingLineQuoteController
        Route::controller(ShippingLineQuoteController::class)->group(function () {
            Route::post('/shipping-line-quotes/get-matches', 'getMatches')->name('v1.shipping.line.quote.get.matches');
        });
        //DocumentController
        Route::controller(DocumentController::class)->group(function () {
            Route::post('/documents', 'store')->name('v1.document.store');
            Route::put('/documents/update/{document}', 'update')->name('v1.document.update');
            Route::delete('/documents/delete', 'delete')->name('v1.document.delete');
        });

        //VesselController
        Route::controller(VesselController::class)->group(function () {
            Route::post('/vessels', 'store')->name('v1.vessel.store');
            Route::put('/vessels/update/{vesselCodeLiner}', 'update')->name('v1.vessel.update');
            Route::delete('/vessels/delete', 'delete')->name('v1.vessel.delete');
        });

        //IncotermController
        Route::controller(IncotermController::class)->group(function () {
            Route::post('/incoterms', 'store')->name('v1.incoterm.store');
            Route::put('/incoterms/update/{incoterm}', 'update')->name('v1.incoterm.update');
            Route::delete('/incoterms/delete', 'delete')->name('v1.incoterm.delete');
        });

        //ContainerController
        Route::controller(ContainerController::class)->group(function () {
            Route::post('/containers', 'store')->name('v1.container.store');
            Route::put('/containers/update/{container}', 'update')->name('v1.container.update');
            Route::delete('/containers/delete', 'delete')->name('v1.container.delete');
        });

        //PackingController
        Route::controller(PackingController::class)->group(function () {
            Route::post('/packings', 'store')->name('v1.packing.store');
            Route::put('/packings/update/{packing}', 'update')->name('v1.packing.update');
            Route::delete('/packings/delete', 'delete')->name('v1.packing.delete');
        });

        //OtherTermController
        Route::controller(OtherTermController::class)->group(function () {
            Route::post('/other-terms', 'store')->name('v1.other.term.store');
            Route::put('/other-terms/update/{otherTerm}', 'update')->name('v1.other.term.update');
            Route::delete('/other-terms/delete', 'delete')->name('v1.other.term.delete');
        });

        //PaymentTermController
        Route::controller(PaymentTermController::class)->group(function () {
            Route::post('/payment-terms', 'store')->name('v1.payment.term.store');
            Route::put('/payment-terms/update/{paymentTerm}', 'update')->name('v1.payment.term.update');
            Route::delete('/payment-terms/delete', 'delete')->name('v1.payment.term.delete');
        });

        //PortController
        Route::controller(PortController::class)->group(function () {
            Route::post('/ports', 'store')->name('v1.port.store');
            Route::put('/ports/update/{port}', 'update')->name('v1.port.update');
            Route::delete('/ports/delete', 'delete')->name('v1.port.delete');
        });

        //ContractTermController
        Route::controller(ContractTermController::class)->group(function () {
            Route::post('/contract-terms', 'store')->name('v1.contract.term.store');
            Route::put('/contract-terms/update/{contractTerm}', 'update')->name('v1.contract.term.update');
            Route::delete('/contract-terms/delete', 'delete')->name('v1.contract.term.delete');
        });

        //DocumentHeadingController
        Route::controller(DocumentHeadingController::class)->group(function () {
            Route::post('/document-headings', 'store')->name('v1.document.heading.store');
            Route::put('/document-headings/update/{documentTitle}', 'update')->name('v1.document.heading.update');
            Route::delete('/document-headings/delete', 'delete')->name('v1.document.heading.delete');
        });

        //CommodityController
        Route::controller(TypeOfCommodityController::class)->group(function () {
            Route::post('/type-of-commodities', 'store')->name('v1.type.of.commodity.store');
            Route::put('/type-of-commodities/update/{typeOfCommodity}', 'update')->name('v1.type.of.commodity.update');
            Route::delete('/type-of-commodities/delete', 'delete')->name('v1.type.of.commodity.delete');
        });

        //PaymentController
        Route::controller(PaymentController::class)->group(function () {
            Route::post('/payments', 'store')->name('v1.payment.store');
            Route::put('/payments/update/{payment}', 'update')->name('v1.payment.update');
            Route::delete('/payments/delete', 'delete')->name('v1.payment.delete');
        });

        //PaymentTypeController
        Route::controller(PaymentTypeController::class)->group(function () {
            Route::post('/payment-types', 'store')->name('v1.payment.type.store');
            Route::put('/payment-types/update/{paymentType}', 'update')->name('v1.payment.type.update');
            Route::delete('/payment-types/delete', 'delete')->name('v1.payment.type.delete');
        });

        //PaymentController
        Route::controller(BankController::class)->group(function () {
            Route::post('/banks', 'store')->name('v1.bank.store');
            Route::put('/banks/update/{bank}', 'update')->name('v1.bank.update');
            Route::delete('/banks/delete', 'delete')->name('v1.bank.delete');
        });
        ##   ##
    });
});


Route::get('/test', function (\Illuminate\Http\Request $request) {
    $so = \App\Models\SaleOrder::find(132);

    dd($so->toArray());
});

// google auth
Route::get('/login/google', [SocialController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [SocialController::class, 'handleGoogleCallback']);

require __DIR__ . '/auth.php';

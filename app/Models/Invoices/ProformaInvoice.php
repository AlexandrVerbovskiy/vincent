<?php

namespace App\Models\Invoices;

use App\Http\Requests\Invoices\ProformaInvoice\StoreRequest;
use App\Http\Requests\Invoices\ProformaInvoice\UpdateRequest;
use App\Models\Bank;
use App\Models\BaseModel;
use App\Models\Country;
use App\Models\Incoterm;
use App\Models\Packing;
use App\Models\Parties\Party;
use App\Models\Payment;
use App\Models\PaymentTerm;
use App\Models\Port;
use App\Models\SaleOrder;
use App\Models\ShippingCompany;
use App\Models\UnitMeasure;
use App\Models\VesselCodeLiner;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;

class ProformaInvoice extends BaseModel
{
    use HasFactory;

    protected $table = 'proforma_invoices';

    protected $fillable = [
        // row 1
        'phone',
        'fax',
        'export_declaration_number',

        'prefix_invoice_number',
        'invoice_number',
        'suffix_invoice_number',

        'import_permit_number',
        'invoice_issue_date',
        'contract_number',
        'agent_reference',
        'ss_co_bkg',

        // row 2
        'export_beneficiary_id',
        'export_beneficiary_raw',
        'consignee_id',
        'consignee_raw',
        'buyer_id',
        'buyer_raw',
        'shipping_company_id',

        // row 3
        'notify_party_id',
        'vessel_id',
        'port_loading_id',
        'port_discharge_id',
        'origin_country_id',
        'destination_country_id',
        'bl_mawb_number',
        'terms_delivery_payment',

        // row 4
        'final_destination_id',
        'insured_percents',
        'insured_value',
        'invoice_value',

        // row 5
        'shipping_mark',
        'packages',
        'incoterm_id',
        'packing_id',

        // row 6
        'unit_measure_id',
        'payment_id',
        'deposit_term_id',
        'total_weight',

        // row 7
        'gst',

        // row 8
        'bank_id',

        //other
        'sale_order_id',
    ];

    private static function preparePartyData(array $data): array
    {
        $data['export_beneficiary_id'] = $data['export_beneficiary']['id'];
        $data['export_beneficiary_raw'] =  $data['export_beneficiary']['raw_data'];

        $data['consignee_id'] = $data['consignee']['id'];
        $data['consignee_raw'] = $data['consignee']['raw_data'];

        $data['buyer_id'] = $data['buyer']['id'];
        $data['buyer_raw'] = $data['buyer']['raw_data'];

        $data['notify_party_id'] = $data['notify_party']['id'];
        $data['notify_party_raw'] = $data['notify_party']['raw_data'];

        return $data;
    }

    public static function createFromRequest(Request $request): ProformaInvoice
    {
        return ProformaInvoice::create(self::preparePartyData($request->validated()));
    }

    public function updateFromRequest(Request $request): bool
    {
        return $this->update(self::preparePartyData($request->validated()));
    }

    private static function leftJoinRelations(): Builder
    {
        return self::query()
            ->leftJoin('ports as port_discharge', 'port_discharge.id', '=', 'proforma_invoices.port_discharge_id')
            ->leftJoin('ports as port_loading', 'port_loading.id', '=', 'proforma_invoices.port_loading_id')
            ->leftJoin('ports as final_destination', 'final_destination.id', '=', 'proforma_invoices.final_destination_id')
            ->leftJoin('unit_measures as unit_measure', 'unit_measure.id', '=', 'proforma_invoices.unit_measure_id')
            ->leftJoin('parties as export_beneficiary', 'export_beneficiary.id', '=', 'proforma_invoices.export_beneficiary_id')
            ->leftJoin('parties as buyer', 'buyer.id', '=', 'proforma_invoices.buyer_id')
            ->leftJoin('parties as consignee', 'consignee.id', '=', 'proforma_invoices.consignee_id')
            ->leftJoin('parties as notify_party', 'notify_party.id', '=', 'proforma_invoices.notify_party_id')
            ->leftJoin('shipping_companies as shipping_company', 'shipping_company.id', '=', 'proforma_invoices.shipping_company_id')
            ->leftJoin('vessel_code_liners as vessel', 'vessel.id', '=', 'proforma_invoices.vessel_id')
            ->leftJoin('countries as origin_country', 'origin_country.id', '=', 'proforma_invoices.origin_country_id')
            ->leftJoin('countries as destination_country', 'destination_country.id', '=', 'proforma_invoices.destination_country_id')
            ->leftJoin('invoice_products', 'invoice_products.proforma_invoice_id', '=', 'proforma_invoices.id')
            ->leftJoin('products', 'products.id', '=', 'invoice_products.product_id')
            ->leftJoin('incoterms', 'incoterms.id', '=', 'proforma_invoices.incoterm_id')
            ->leftJoin('payments as payment', 'payment.id', '=', 'proforma_invoices.payment_id')
            ->leftJoin('payment_terms as deposit_term', 'deposit_term.id', '=', 'proforma_invoices.deposit_term_id')
            ->leftJoin('banks as bank', 'bank.id', '=', 'proforma_invoices.bank_id');
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoinRelations()
            ->select('proforma_invoices.*')
            ->groupBy('proforma_invoices.id')
            ->with([
                'exportBeneficiary',
                'consignee',
                'buyer',
                'shippingCompany',
                'notifyParty',
                'vessel',
                'portLoading',
                'portDischarge',
                'originCountry',
                'destinationCountry',
                'finalDestination',
                'unitMeasure',
                'products',
                'payment',
                'depositTerm',
                'bank',
                'incoterm',
                'packing',
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function exportBeneficiary()
    {
        return $this->belongsTo(Party::class, 'export_beneficiary_id');
    }

    public function consignee()
    {
        return $this->belongsTo(Party::class, 'consignee_id');
    }

    public function buyer()
    {
        return $this->belongsTo(Party::class, 'buyer_id');
    }

    public function shippingCompany()
    {
        return $this->belongsTo(ShippingCompany::class, 'shipping_company_id');
    }

    public function notifyParty()
    {
        return $this->belongsTo(Party::class, 'notify_party_id');
    }

    public function vessel()
    {
        return $this->belongsTo(VesselCodeLiner::class, 'vessel_id');
    }

    public function portLoading()
    {
        return $this->belongsTo(Port::class, 'port_loading_id');
    }

    public function portDischarge()
    {
        return $this->belongsTo(Port::class, 'port_discharge_id');
    }

    public function originCountry()
    {
        return $this->belongsTo(Country::class, 'origin_country_id');
    }

    public function destinationCountry()
    {
        return $this->belongsTo(Country::class, 'destination_country_id');
    }

    public function finalDestination()
    {
        return $this->belongsTo(Port::class, 'final_destination_id');
    }

    public function unitMeasure()
    {
        return $this->belongsTo(UnitMeasure::class, 'unit_measure_id');
    }

    public function products()
    {
        return $this->hasMany(InvoiceProduct::class, 'proforma_invoice_id', 'id');
    }

    public function attachProducts(UpdateRequest|StoreRequest $request): void
    {
        $requestProducts = $request->validated('products');

        foreach ($requestProducts as $productRequest) {
            $this->products()->updateOrCreate(['id' => $productRequest['id']], $productRequest);
        }

        // remove products
        InvoiceProduct::removeHasMany($this->products(), $requestProducts);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'payment_id');
    }

    public function depositTerm()
    {
        return $this->belongsTo(PaymentTerm::class, 'deposit_term_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function incoterm()
    {
        return $this->belongsTo(Incoterm::class);
    }

    public function packing()
    {
        return $this->belongsTo(Packing::class);
    }

    public function saleOrder()
    {
        return $this->belongsTo(SaleOrder::class);
    }
}

<?php

namespace App\Models;

use App\Http\Requests\PurchaseOrder\StoreRequest;
use App\Http\Requests\PurchaseOrder\UpdateRequest;
use App\Models\Orders\PurchaseOrder\PurchaseOrderProduct;
use App\Models\Orders\SaleOrder\SaleOrderProduct;
use App\Models\Parties\Party;
use App\Models\Preffixes\LoadingPrefix;
use App\Models\Suffixes\LoadingSuffix;
use App\Traits\NoteTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory, NoteTrait;

    protected $table = 'purchase_orders';

    protected $fillable = [
        'po_number',
        'title',
        'contract_date',
        'buyer_id',
        'seller_id',
        'quantity_tolerance',
        'currency_id',
        'unit_measure_id',
        'origin_country_id',
        'incoterm_id',
        'packing_id',
        'payment_id',
        'contract_value',
        // other_terms
        //        payment terms
        //        ETA
        'port_loading_id',
        'latest_date_shipment',
        'loading',
        'loading_prefix',
        'loading_suffix',
        'note_id',
        //        attachments
        //        contract terms
        'additional_conditions',

        'document_heading_id',
    ];

    public static function createFromRequest(StoreRequest $request) : PurchaseOrder
    {
        $noteId = null;

        if ($request->validated('note.other_note')) {
            $noteId = Note::create(['other_note' => $request->validated('note.other_note')])->id;
        }

        $loadingPrefix = $request->validated('loading_prefix');
        $loadingSuffix = $request->validated('loading_suffix');

        $purchaseOrder = PurchaseOrder::create([
            'po_number' => $request->validated('po_number'),
            'title' => $request->validated('title'),
            'contract_date' => $request->validated('contract_date'),
            'buyer_id' => $request->validated('buyer.id'),
            'seller_id' => $request->validated('seller.id'),
            'quantity_tolerance' => $request->validated('quantity_tolerance'),
            'currency_id' => $request->validated('currency.id'),
            'unit_measure_id' => $request->validated('unit_measure.id'),
            'contract_value' => $request->validated('contract_value'),
            'port_loading_id' => $request->validated('port_loading.id'),
            'loading' => $request->validated('loading'),
            'loading_prefix' => $loadingPrefix ? LoadingPrefix::firstOrCreate(['title' => $loadingPrefix])->title : null,
            'loading_suffix' => $loadingSuffix ? LoadingSuffix::firstOrCreate(['name' => $loadingSuffix])->name : null,
            'origin_country_id' => Country::find($request->validated('origin_country.id'))->id,
            'incoterm_id' => $request->validated('incoterm_id'),
            'packing_id' => $request->validated('packing_id'),
            'payment_id' => $request->validated('payment_id'),
            'latest_date_shipment' => $request->validated('latest_date_shipment'),
            'note_id' => $noteId,
            'additional_conditions' => $request->validated('additional_conditions'),
            'document_heading_id' => $request->validated('heading.id') ?: null,
        ]);

        $purchaseOrder->attachProducts($request);

        return $purchaseOrder;
    }

    public function updateFromRequest(UpdateRequest $request) : PurchaseOrder
    {
        $note = $this->createOrUpdateNote($request);
        $loadingPrefix = $request->validated('loading_prefix');
        $loadingSuffix = $request->validated('loading_suffix');

        $this->update([
            'po_number' => $request->validated('po_number'),
            'title' => $request->validated('title'),
            'contract_date' => $request->validated('contract_date'),
            'buyer_id' => $request->validated('buyer.id'),
            'seller_id' => $request->validated('seller.id'),
            'quantity_tolerance' => $request->validated('quantity_tolerance'),
            'currency_id' => $request->validated('currency.id'),
            'unit_measure_id' => $request->validated('unit_measure.id'),
            'contract_value' => $request->validated('contract_value'),
            'port_loading_id' => $request->validated('port_loading.id'),
            'loading' => $request->validated('loading'),
            'loading_prefix' => $loadingPrefix ? LoadingPrefix::firstOrCreate(['title' => $loadingPrefix])->title : null,
            'loading_suffix' => $loadingSuffix ? LoadingSuffix::firstOrCreate(['name' => $loadingSuffix])->name : null,
            'origin_country_id' => Country::find($request->validated('origin_country.id'))->id,
            'incoterm_id' => $request->validated('incoterm_id'),
            'packing_id' => $request->validated('packing_id'),
            'payment_id' => $request->validated('payment_id'),
            'latest_date_shipment' => $request->validated('latest_date_shipment'),
            'note_id' => $note?->id,
            'additional_conditions' => $request->validated('additional_conditions'),
            'document_heading_id' => $request->validated('heading.id') ?: null,
        ]);

        $this->attachProducts($request);

        return $this;
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('parties as buyer', 'buyer.id', '=', 'purchase_orders.buyer_id')
            ->leftJoin('parties as seller', 'seller.id', '=', 'purchase_orders.seller_id')
            ->leftJoin('ports as port_loading', 'port_loading.id', '=', 'purchase_orders.port_loading_id')
            ->leftJoin('countries', 'countries.id', '=', 'purchase_orders.origin_country_id')
            ->leftJoin('commodities', 'commodities.id', '=', 'purchase_orders.commodity_id')
            ->leftJoin('currencies', 'currencies.id', '=', 'purchase_orders.currency_id')
            ->leftJoin('incoterms', 'incoterms.id', '=', 'purchase_orders.incoterm_id')
            ->leftJoin('packings', 'packings.id', '=', 'purchase_orders.packing_id')
            ->leftJoin('payments', 'payments.id', '=', 'purchase_orders.payment_id')
            ->leftJoin('unit_measures', 'unit_measures.id', '=', 'purchase_orders.unit_measure_id')
            ->select('purchase_orders.*')
            ->groupBy('purchase_orders.id')
            ->with(
                'buyer',
                'seller',
                'currency',
                'unitMeasure',
                'portLoading',
                'originCountry',
                'incoterm',
                'packing',
                'payment',
                'paymentTerms',
                'otherTerms',
                'note',
                'etas',
                'attachments',
                'contractTerms',
                'documentHeading',
                'products',
            );

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                if (str_contains($column, '.')) {
                    // Split the column by dot and get the table and field names
                    $relations = explode('.', $column);

                    //  if model has not relation has not
                    if (count($relations) <= 2){
                        $relation = $relations[0];
                        $field = $relations[1];

                        $query->orWhereHas($relation, function ($query) use ($field, $value) {
                            $query->where($field, 'LIKE', "%$value%");
                        });
                    }else{
                        for($i = 0; $i < count($relations) - 2; $i++){
                            $currentRelation = $relations[$i];
                            $nextRelation = $relations[$i + 1];
                            $field = $relations[count($relations) - 1];

                            $query->orWhereHas($currentRelation, function ($query) use ($field, $value,$nextRelation) {
                                $query->whereHas($nextRelation, function ($query) use ($field, $value) {
                                    $query->where($field, 'LIKE', "%$value%");
                                });
                            });
                        }
                    }
                } else {
                    // If there's no dot in the column name, perform a regular OR condition
                    $query->orWhere($column, 'LIKE', "%$value%");
                }
            }
        }

        if (!empty($options['filters']['etaRange'])) {
            $etaRange = $options['filters']['etaRange'];

            $query->whereHas('etas', function ($subquery) use ($etaRange) {
                $subquery->whereBetween('date', [
                    Carbon::create($etaRange[0])->format('Y-m-d'),
                    Carbon::create($etaRange[1])->format('Y-m-d')
                ]);
            });
        }

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function buyer()
    {
        return $this->belongsTo(Party::class);
    }

    public function seller()
    {
        return $this->belongsTo(Party::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function unitMeasure()
    {
        return $this->belongsTo(UnitMeasure::class);
    }

    public function portLoading()
    {
        return $this->belongsTo(Port::class);
    }

    public function originCountry()
    {
        return $this->belongsTo(Country::class,'origin_country_id');
    }

    public function incoterm()
    {
        return $this->belongsTo(Incoterm::class);
    }

    public function packing()
    {
        return $this->belongsTo(Packing::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function paymentTerms()
    {
        return $this->belongsToMany(PaymentTerm::class, 'purchase_order_payment_term', 'purchase_order_id', 'payment_term_id');
    }

    public function otherTerms()
    {
        return $this->belongsToMany(OtherTerm::class, 'purchase_order_other_term', 'purchase_order_id', 'other_term_id');
    }

    public function etas()
    {
        return $this->belongsToMany(EstimatedTimeAccomplishment::class, 'purchase_order_estimated_time', 'purchase_order_id', 'estimated_time_id');
    }

    public function note()
    {
        return $this->belongsTo(Note::class);
    }

    public function contractTerms()
    {
        return $this->belongsToMany(ContractTerm::class, 'purchase_order_contract_term', 'purchase_order_id', 'contract_term_id');
    }

    public function documentHeading()
    {
        return $this->belongsTo(DocumentTitle::class);
    }

    public function products()
    {
        return $this->hasMany(PurchaseOrderProduct::class, 'purchase_order_id', 'id');
    }

    public function attachProducts(UpdateRequest|StoreRequest $request): void
    {
        $requestProducts = $request->validated('products');

        PurchaseOrderProduct::removeNotInIdsFromArray($requestProducts);

        foreach ($requestProducts as $productRequest) {
            $this->products()->updateOrCreate(['id' => $productRequest['id']], $productRequest);
        }
    }
}

<?php

namespace App\Models;

use App\Http\Requests\SaleOrder\StoreRequest;
use App\Http\Requests\SaleOrder\UpdateRequest;
use App\Models\Orders\SaleOrder\SaleOrderProduct;
use App\Models\Parties\Party;
use App\Models\Preffixes\LoadingPrefix;
use App\Models\Preffixes\ShipmentSchedulePrefix;
use App\Traits\NoteTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SaleOrder extends BaseModel
{
    use HasFactory, NoteTrait;

    protected $table = 'sale_orders';

    protected $with = [
        'buyer',
        'seller',
        'commodity',
        'typeOfCommodity',
        'container',
        'currency',
        'unitMeasure',
        'portDestination',
        'portLoading',
        'incoterm',
        'packing',
        'payment',
        'paymentTerms',
        'contractTerms',
        'otherTerms',
        'bank',
        'blInstructions',
        'note',
        'etas',
        'documents',
        'products',
    ];

    protected $fillable = [
        'heading',
        'title',
        'contract_number',
        'contract_date',
        'buyer_id',
        'seller_id',
        'quantity_tolerance',
        'container_id',
        'containers_quantity',
        'currency_id',
        'unit_measure_id',
        'total_value',
        'contract_value',
        'port_destination_id',
        'port_loading_id',
        'incoterm_id',
        'packing_id',
        'payment_id',
        // other_terms
        // payment terms
        // ETA
        // documents
        //products
        'shipment_schedule',
        'shipment_schedule_prefix',
        'loading_requirement',
        'loading_prefix',
        'seller_bank_id',
        'bl_instruction_id',
        'note_id',
        'additional_conditions',

        'quality_photos',
    ];

    protected $casts = [
        'quality_photos' => 'array',
    ];

    private static function leftJoinRelations(): Builder
    {
        return self::query()
            ->leftJoin('parties as buyer', 'buyer.id', '=', 'sale_orders.buyer_id')
            ->leftJoin('parties as seller', 'seller.id', '=', 'sale_orders.seller_id')
            ->leftJoin('ports as port_destination', 'port_destination.id', '=', 'sale_orders.port_destination_id')
            ->leftJoin('ports as port_loading', 'port_loading.id', '=', 'sale_orders.port_loading_id')
            ->leftJoin('commodities', 'commodities.id', '=', 'sale_orders.commodity_id')
            ->leftJoin('type_of_commodities', 'type_of_commodities.id', '=', 'sale_orders.type_of_commodity_id')
            ->leftJoin('containers', 'containers.id', '=', 'sale_orders.container_id')
            ->leftJoin('currencies', 'currencies.id', '=', 'sale_orders.currency_id')
            ->leftJoin('incoterms', 'incoterms.id', '=', 'sale_orders.incoterm_id')
            ->leftJoin('packings', 'packings.id', '=', 'sale_orders.packing_id')
            ->leftJoin('payments', 'payments.id', '=', 'sale_orders.payment_id')
            ->leftJoin('unit_measures', 'unit_measures.id', '=', 'sale_orders.unit_measure_id');
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoinRelations()
            ->select('sale_orders.*')
            ->groupBy('sale_orders.id');

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public static function createFromRequest(StoreRequest $request): SaleOrder
    {
        $loadingPrefix = $request->validated('loading_prefix');
        $shipmentSchedulePrefix = $request->validated('shipment_schedule_prefix');
        $blInstruction = BillOfLadingInstruction::firstOrCreate($request);

        return SaleOrder::create([
            'title' => $request->validated('title'),
            'contract_number' => $request->validated('contract_number'),
            'contract_date' => $request->validated('contract_date'),
            'buyer_id' => $request->validated('buyer.id'),
            'seller_id' => $request->validated('seller.id'),
            'quantity_tolerance' => $request->validated('quantity_tolerance'),
            'container_id' => $request->validated('container_id'),
            'containers_quantity' => $request->validated('containers_quantity'),
            'currency_id' => $request->validated('currency.id'),
            'unit_measure_id' => $request->validated('unit_measure.id'),
            'contract_value' => $request->validated('contract_value'),
            'port_destination_id' => $request->validated('port_destination.id') ?: null,
            'port_loading_id' => $request->validated('port_loading.id') ?: null,
            'incoterm_id' => $request->validated('incoterm_id'),
            'packing_id' => $request->validated('packing_id'),
            'payment_id' => $request->validated('payment_id'),
            'shipment_schedule' => $request->validated('shipment_schedule'),
            'shipment_schedule_prefix' =>
                $shipmentSchedulePrefix ? ShipmentSchedulePrefix::firstOrCreate([
                    'title' => $shipmentSchedulePrefix])->title : null,
            'loading_requirement' => $request->validated('loading_requirement'),
            'loading_prefix' => $loadingPrefix ? LoadingPrefix::firstOrCreate(['title' => $loadingPrefix])->title : null,
            'seller_bank_id' => $request->validated('seller_bank_id'),
            'bl_instruction_id' => $blInstruction ? $blInstruction->id : null,
            'note_id' => $request->validated('note.other_note') ? Note::create(['other_note' => $request->validated('note.other_note')])->id : null,
            'additional_conditions' => $request->validated('additional_conditions'),
        ]);
    }

    public function updateFromRequest(UpdateRequest $request): void
    {
        $loadingPrefix = $request->validated('loading_prefix');
        $shipmentSchedulePrefix = $request->validated('shipment_schedule_prefix');
        $billOfLadingInstruction = BillOfLadingInstruction::firstOrCreate($request);
        $note = $this->createOrUpdateNote($request);

        $this->update([
            'title' => $request->validated('title'),
            'contract_number' => $request->validated('contract_number'),
            'contract_date' => $request->validated('contract_date'),
            'buyer_id' => $request->validated('buyer.id'),
            'seller_id' => $request->validated('seller.id'),
            'quantity_tolerance' => $request->validated('quantity_tolerance'),
            'container_id' => $request->validated('container_id'),
            'containers_quantity' => $request->validated('containers_quantity'),
            'currency_id' => $request->validated('currency.id'),
            'unit_measure_id' => $request->validated('unit_measure.id'),
            'contract_value' => $request->validated('contract_value'),
            'port_destination_id' => $request->validated('port_destination.id') ?: null,
            'port_loading_id' => $request->validated('port_loading.id') ?: null,
            'incoterm_id' => $request->validated('incoterm_id'),
            'packing_id' => $request->validated('packing_id'),
            'payment_id' => $request->validated('payment_id'),
            'shipment_schedule' => $request->validated('shipment_schedule'),
            'shipment_schedule_prefix' =>
                $shipmentSchedulePrefix ? ShipmentSchedulePrefix::firstOrCreate([
                    'title' => $shipmentSchedulePrefix])->title : null,
            'loading_requirement' => $request->validated('loading_requirement'),
            'loading_prefix' => $loadingPrefix ? LoadingPrefix::firstOrCreate([
                'title' => $loadingPrefix])->title : null,
            'seller_bank_id' => $request->validated('seller_bank_id'),
            'bl_instruction_id' => $billOfLadingInstruction ? $billOfLadingInstruction->id : null,
            'note_id' => $note?->id,
            'additional_conditions' => $request->validated('additional_conditions'),
        ]);
        $this->attachProducts($request);
    }

    public function attachProducts(UpdateRequest|StoreRequest $request): void
    {
        $requestProducts = $request->validated('products');

        SaleOrderProduct::removeNotInIdsFromArray($requestProducts);

        foreach ($requestProducts as $productRequest) {
            $this->products()->updateOrCreate(['id' => $productRequest['id']], $productRequest);
        }
    }

    public function saleOrder()
    {
        return $this->belongsTo(SaleOrder::class, 'id', 'id');
    }

    public function buyer()
    {
        return $this->belongsTo(Party::class);
    }

    public function seller()
    {
        return $this->belongsTo(Party::class);
    }

    public function commodity()
    {
        return $this->belongsTo(Product::class, 'commodity_id');
    }

    public function typeOfCommodity()
    {
        return $this->belongsTo(TypeOfCommodity::class);
    }

    public function container()
    {
        return $this->belongsTo(Container::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function unitMeasure()
    {
        return $this->belongsTo(UnitMeasure::class);
    }

    public function portDestination()
    {
        return $this->belongsTo(Port::class);
    }

    public function portLoading()
    {
        return $this->belongsTo(Port::class);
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
        return $this->belongsToMany(PaymentTerm::class, 'sale_order_payment_term', 'sale_order_id', 'payment_term_id');
    }

    public function contractTerms()
    {
        return $this->belongsToMany(ContractTerm::class, 'sale_order_contract_term', 'sale_order_id', 'contract_term_id');
    }

    public function otherTerms()
    {
        return $this->belongsToMany(OtherTerm::class, 'sale_order_other_term', 'sale_order_id', 'other_term_id');
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'seller_bank_id');
    }

    public function blInstructions()
    {
        return $this->belongsTo(BillOfLadingInstruction::class, 'bl_instruction_id')->with([
            'shipper',
            'consignee',
            'notifyParty',
        ]);
    }

    public function etas()
    {
        return $this->belongsToMany(EstimatedTimeAccomplishment::class, 'sale_order_estimated_time', 'sale_order_id', 'estimated_time_id');
    }

    public function documents()
    {
        return $this->belongsToMany(Document::class, 'sale_order_document', 'sale_order_id', 'document_id');
    }

    public function note()
    {
        return $this->belongsTo(Note::class);
    }

    public function products()
    {
        return $this->hasMany(SaleOrderProduct::class, 'sale_order_id', 'id');
    }

    public function createSaleOrderProduct(array $saleOrderProducts = []): void
    {
        foreach ($saleOrderProducts as $saleOrderProduct) {
            $saleOrderProduct['sale_order_id'] = $this->id;

            SaleOrderProduct::create($saleOrderProduct);
        }
    }

    public function updateSaleOrderProduct(array $saleOrderProducts = []): void
    {
        ///
    }
}

<?php

namespace App\Models;

use App\Models\Parties\Party;
use App\Traits\NoteTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleOrder extends Model
{
    use HasFactory, NoteTrait;

    protected $table = 'sale_orders';

    protected $hidden = [
        'buyer_id',
        'seller_id',
        'commodity_id',
        'container_id',
        'currency_id',
        'unit_measure_id',
        'port_discharge_id',
        'port_destination_id',
        'port_loading_id',
        'incoterm_id',
        'packing_id',
        'payment_id',
        'seller_bank_id',
        'note_id',
        'updated_at',
    ];

    protected $fillable = [
        'heading',
        'title',
        'contract_number',
        'contract_date',
        'buyer_id',
        'seller_id',
        'commodity_id',
        'type_of_commodity_id',
        'quantity',
        'quantity_tolerance',
        'container_id',
        'containers_quantity',
        'unit_price',
        'currency_id',
        'unit_measure_id',
        'total_value',
        'contract_value',
        'port_discharge_id',
        'port_destination_id',
        'port_loading_id',
        'incoterm_id',
        'packing_id',
        'payment_id',
        // other_terms
        // payment terms
        // ETA
        // documents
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

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('parties as buyer', 'buyer.id', '=', 'sale_orders.buyer_id')
            ->leftJoin('parties as seller', 'seller.id', '=', 'sale_orders.seller_id')
            ->leftJoin('ports as port_discharge', 'port_discharge.id', '=', 'sale_orders.port_discharge_id')
            ->leftJoin('ports as port_destination', 'port_destination.id', '=', 'sale_orders.port_destination_id')
            ->leftJoin('ports as port_loading', 'port_loading.id', '=', 'sale_orders.port_loading_id')
            ->leftJoin('commodities', 'commodities.id', '=', 'sale_orders.commodity_id')
            ->leftJoin('type_of_commodities', 'type_of_commodities.id', '=', 'sale_orders.type_of_commodity_id')
            ->leftJoin('containers', 'containers.id', '=', 'sale_orders.container_id')
            ->leftJoin('currencies', 'currencies.id', '=', 'sale_orders.currency_id')
            ->leftJoin('incoterms', 'incoterms.id', '=', 'sale_orders.incoterm_id')
            ->leftJoin('packings', 'packings.id', '=', 'sale_orders.packing_id')
            ->leftJoin('payments', 'payments.id', '=', 'sale_orders.payment_id')
            ->leftJoin('unit_measures', 'unit_measures.id', '=', 'sale_orders.unit_measure_id')
            ->select('sale_orders.*')
            ->groupBy('sale_orders.id')
            ->with(
                'buyer',
                'seller',
                'commodity',
                'typeOfCommodity',
                'container',
                'currency',
                'unitMeasure',
                'portDischarge',
                'portDestination',
                'portLoading',
                'incoterm',
                'packing',
                'payment',
                'paymentTerms',
                'contractTerms',
                'otherTerms',
                'sellerBank',
                'blInstructions',
                'note',
                'etas',
                'documents'
            );

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                if (str_contains($column, '.')) {
                    // Split the column by dot and get the table and field names
                    $relations = explode('.', $column);

                    //  if model has not relation has not
                    if (count($relations) <= 2) {
                        $relation = $relations[0];
                        $field = $relations[1];

                        $query->orWhereHas($relation, function ($query) use ($field, $value) {
                            $query->where($field, 'LIKE', "%$value%");
                        });
                    } else {
                        for ($i = 0; $i < count($relations) - 2; $i++) {
                            $currentRelation = $relations[$i];
                            $nextRelation = $relations[$i + 1];
                            $field = $relations[count($relations) - 1];

                            $query->orWhereHas($currentRelation, function ($query) use ($field, $value, $nextRelation) {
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
        return $this->belongsTo(Commodity::class);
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

    public function portDischarge()
    {
        return $this->belongsTo(Port::class);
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

    public function sellerBank()
    {
        return $this->belongsTo(SellerBank::class);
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
}

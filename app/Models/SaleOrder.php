<?php

namespace App\Models;

use App\Models\Parties\Party;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleOrder extends Model
{
    use HasFactory;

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
        'incoterm_id',
        'packing_id',
        'payment_id',
        'payment_term_id',
        'seller_bank_id',
        'note_id',
        'updated_at',
    ];

    protected $fillable = [
        'heading',
        'title',
        'contract_number',
        'buyer_id',
        'seller_id',
        'commodity_id',
        'quantity',
        'quantity_tolerance',
        'container_id',
        'unit_price',
        'currency_id',
        'unit_measure_id',
        'total_value',
        'contract_value',
        'port_discharge_id',
        'port_destination_id',
        'incoterm_id',
        'packing_id',
        'payment_id',
        'payment_term_id',
        //        ETA
        // documents
        'shipment_schedule',
        'loading_requirement',
        'seller_bank_id',
        'bl_instruction_id',
        'note_id',
        'additional_conditions',
    ];

    public static function getAllWithFilter(array $options)
    {
//        dd($options);

        $query = self::leftJoin('parties as buyer', 'buyer.id', '=', 'sale_orders.buyer_id')
            ->leftJoin('parties as seller', 'seller.id', '=', 'sale_orders.seller_id')
            ->leftJoin('ports as port_discharge', 'port_discharge.id', '=', 'sale_orders.port_discharge_id')
            ->leftJoin('ports as port_destination', 'port_destination.id', '=', 'sale_orders.port_destination_id')
            ->leftJoin('commodities', 'commodities.id', '=', 'sale_orders.commodity_id')
            ->leftJoin('containers', 'containers.id', '=', 'sale_orders.container_id')
            ->leftJoin('currencies', 'currencies.id', '=', 'sale_orders.currency_id')
            ->leftJoin('incoterms', 'incoterms.id', '=', 'sale_orders.incoterm_id')
            ->leftJoin('packings', 'packings.id', '=', 'sale_orders.packing_id')
            ->leftJoin('payments', 'payments.id', '=', 'sale_orders.payment_id')
            ->leftJoin('payment_terms', 'payment_terms.id', '=', 'sale_orders.payment_term_id')
            ->select(
                'sale_orders.*',
                'buyer.name as buyer_name',
                'seller.name as seller_name',
                'port_discharge.name as port_discharge_name',
                'port_destination.name as port_destination_name',
                'commodities.name as commodity_name',
                'containers.name as container_name',
                'currencies.code as currency_code',
                'payments.name as payment_name',
                'payment_terms.name as payment_term_name',
            )
            ->groupBy('sale_orders.id')
            ->with(
                'buyer',
                'seller',
                'commodity',
                'container',
                'currency',
                'unitMeasure',
                'portDischarge',
                'portDestination',
                'incoterm',
                'packing',
                'payment',
                'paymentTerm',
                'sellerBank',
                'blInstructions',
                'note',
                'etas',
                'documents'
            );

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                $query->orWhere($column, 'LIKE', "%$value%");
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

    public function paymentTerm()
    {
        return $this->belongsTo(PaymentTerm::class);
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
            'contractTerms'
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

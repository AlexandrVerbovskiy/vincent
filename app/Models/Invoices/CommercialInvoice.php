<?php

namespace App\Models\Invoices;

use App\Models\Country;
use App\Models\EstimatedTimeAccomplishment;
use App\Models\Incoterm;
use App\Models\Parties\Party;
use App\Models\PaymentTerm;
use App\Models\Port;
use App\Models\SellerBank;
use App\Models\ShippingCompany;
use App\Models\UnitMeasure;
use App\Models\VesselCodeLiner;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommercialInvoice extends Model
{
    use HasFactory;

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'logo',
        'title',
        'invoice_number',
        'invoice_issue_date',
        'contract_number',

        'buyer_id',
        'exporter_id',
        'consignee_id',
        'notify_party_id',
        'shipping_company_id',
        'origin_country_id',
        'destination_country_id',
        // BILL OF LADING // ( none)
        'incoterm_id',
        // PAYMENT TERMS
        'vessel_id',
        'port_loading_id',
        'port_discharge_id',
        'port_destination_id',

        'insured_value',
        'mark',
        'number_of_packing',

        'unit_measure_id',

        'description_of_goods',
        'net_cargo_weight',
        'unit_price',
        'total_value',
        'deposit_paid',
        'balance_due',

        //ETAS
        'bank_id',

        'additional_information',
        'lc_number',
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('ports as port_discharge', 'port_discharge.id', '=', 'commercial_invoices.port_discharge_id')
            ->leftJoin('ports as port_destination', 'port_destination.id', '=', 'commercial_invoices.port_destination_id')
            ->leftJoin('ports as port_loading', 'port_loading.id', '=', 'commercial_invoices.port_loading_id')
            ->leftJoin('incoterms', 'incoterms.id', '=', 'commercial_invoices.incoterm_id')
            ->leftJoin('unit_measures', 'unit_measures.id', '=', 'commercial_invoices.unit_measure_id')
            ->select('commercial_invoices.*')
            ->groupBy('commercial_invoices.id')
            ->with(
                'buyer',
                'exporter',
                'consignee',
                'notifyParty',
                'shippingCompany',
                'originCountry',
                'destinationCountry',
                'incoterm',
                'paymentTerms',
                'vessel',
                'portDischarge',
                'portDestination',
                'portLoading',
                'unitMeasure',
                'etas',
                'bank',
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

    public function buyer()
    {
        return $this->belongsTo(Party::class);
    }

    public function exporter()
    {
        return $this->belongsTo(Party::class);
    }

    public function consignee()
    {
        return $this->belongsTo(Party::class);
    }

    public function notifyParty()
    {
        return $this->belongsTo(Party::class);
    }

    public function shippingCompany()
    {
        return $this->belongsTo(ShippingCompany::class);
    }

    public function originCountry()
    {
        return $this->belongsTo(Country::class);
    }

    public function destinationCountry()
    {
        return $this->belongsTo(Country::class);
    }

    public function incoterm()
    {
        return $this->belongsTo(Incoterm::class);
    }

    public function paymentTerms()
    {
        return $this->belongsToMany(PaymentTerm::class, 'commercial_invoice_payment_term', 'commercial_invoice_id', 'payment_term_id');
    }

    public function vessel()
    {
        return $this->belongsTo(VesselCodeLiner::class);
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

    public function unitMeasure()
    {
        return $this->belongsTo(UnitMeasure::class);
    }

    public function etas()
    {
        return $this->belongsToMany(EstimatedTimeAccomplishment::class, 'commercial_invoice_estimated_time', 'commercial_invoice_id', 'estimated_time_id');
    }

    public function bank()
    {
        return $this->belongsTo(SellerBank::class);
    }

}

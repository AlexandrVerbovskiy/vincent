<?php

namespace App\Models\LogisticQuotes;

use App\Models\BaseModel;
use App\Models\Container;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Port;
use App\Models\Product;
use App\Models\Rates\Bunker;
use App\Models\Rates\CargoReleaseFee;
use App\Models\Rates\CarrierSecurityFee;
use App\Models\Rates\CleaningChargeDestination;
use App\Models\Rates\CustomsDocFeeDestination;
use App\Models\Rates\DestinationDocFee;
use App\Models\Rates\DestinationLandFreight;
use App\Models\Rates\DestinationThc;
use App\Models\Rates\DocumentFee;
use App\Models\Rates\EmsScc;
use App\Models\Rates\EquipmentMaintenanceFee;
use App\Models\Rates\LocalSupplementaryChargeDest;
use App\Models\Rates\Othc;
use App\Models\Rates\Sea;
use App\Models\Rates\SealingChargeDestination;
use App\Models\Rates\TaxImport;
use App\Models\Shipment;
use App\Models\ShippingCompany;
use App\Models\TypeOfCommodity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShippingLineQuote extends BaseModel
{
    use HasFactory;

    protected $table = 'shipping_line_quotes';

    protected $with = [
        'shippingCompany',
        'loadPort',
        'transshipmentPort',
        'destinationPort',
        ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'shipping_company_id',
        'rate_start_date',
        'rate_end_date',
        'quote_contract_reference',
        'routing_party',
        'origin_country_id',

        'load_port_id',
        'transshipment_port_id',
        'destination_port_id',

        'destination_country',
        'free_time_port_of_loading',
        'commodity_type_id',
        'container_id',
        'rate_types',
        'currency_id',

        'sea_id',
        'bunker_id',
        'othc_id',
        'carrier_security_fee_id',
        'ems_scc_id',
        'destination_land_freight_id',
        'document_fee_id',
        'destination_thc_id',
        'destination_doc_fee_id',
        'equipment_maintenance_fee_id',
        'cleaning_charge_destination_id',
        'customs_doc_fee_destination_id',
        'local_supplementary_charge_dest_id',
        'cargo_release_fee_id',
        'sealing_charge_destination_id',
        'tax_import_id',

        'overall_freight_rate',
        'overall_freight_selected_rate'
    ];

    private static function leftJoinRelations(): Builder
    {
        return self::query()
            ->leftJoin('shipping_companies', 'shipping_companies.id', '=', 'shipping_line_quotes.shipping_company_id')
            ->leftJoin('currencies', 'currencies.id', '=', 'shipping_line_quotes.currency_id')
            ->leftJoin('containers', 'containers.id', '=', 'shipping_line_quotes.container_id')
            ->leftJoin('countries as origin_country', 'origin_country.id', '=', 'shipping_line_quotes.origin_country_id')
            ->leftJoin('type_of_commodities as typeCommodity', 'typeCommodity.id', '=', 'shipping_line_quotes.commodity_type_id')
            ->leftJoin('ports as loadPort', 'loadPort.id', '=', 'shipping_line_quotes.load_port_id')
            ->leftJoin('ports as transshipmentPort', 'transshipmentPort.id', '=', 'shipping_line_quotes.transshipment_port_id')
            ->leftJoin('ports as destinationPort', 'destinationPort.id', '=', 'shipping_line_quotes.destination_port_id');
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoinRelations()
            ->select('shipping_line_quotes.*')
            ->groupBy('shipping_line_quotes.id')
            ->with([
                'shippingCompany',
                'currency',
                'container',

                'loadPort',
                'transshipmentPort',
                'destinationPort',

                'typeCommodity',
                'sea',
                'bunker',
                'othc',
                'carrierSecurityFee',
                'emsScc',
                'destinationLandFreight',
                'documentFee',
                'destinationThc',
                'destinationDocFee',
                'equipmentMaintenanceFee',
                'cleaningChargeDestination',
                'customsDocFeeDestination',
                'localSupplementaryChargeDest',
                'cargoReleaseFee',
                'sealingChargeDestination',
                'taxImport',
                'originCountry',
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function container()
    {
        return $this->belongsTo(Container::class);
    }

    public function shippingCompany()
    {
        return $this->belongsTo(ShippingCompany::class);
    }

    public function originCountry()
    {
        return $this->belongsTo(Country::class);
    }

    public function typeCommodity()
    {
        return $this->belongsTo(TypeOfCommodity::class,'commodity_type_id');
    }

    public function sea()
    {
        return $this->belongsTo(Sea::class);
    }

    public function bunker()
    {
        return $this->belongsTo(Bunker::class);
    }

    public function othc()
    {
        return $this->belongsTo(Othc::class);
    }

    public function carrierSecurityFee()
    {
        return $this->belongsTo(CarrierSecurityFee::class);
    }

    public function emsScc()
    {
        return $this->belongsTo(EmsScc::class);
    }

    public function destinationLandFreight()
    {
        return $this->belongsTo(DestinationLandFreight::class);
    }

    public function documentFee()
    {
        return $this->belongsTo(DocumentFee::class);
    }

    public function destinationThc()
    {
        return $this->belongsTo(DestinationThc::class);
    }

    public function destinationDocFee()
    {
        return $this->belongsTo(DestinationDocFee::class);
    }

    public function equipmentMaintenanceFee()
    {
        return $this->belongsTo(EquipmentMaintenanceFee::class);
    }

    public function cleaningChargeDestination()
    {
        return $this->belongsTo(CleaningChargeDestination::class);
    }

    public function customsDocFeeDestination()
    {
        return $this->belongsTo(CustomsDocFeeDestination::class);
    }

    public function localSupplementaryChargeDest()
    {
        return $this->belongsTo(LocalSupplementaryChargeDest::class);
    }

    public function cargoReleaseFee()
    {
        return $this->belongsTo(CargoReleaseFee::class);
    }

    public function sealingChargeDestination()
    {
        return $this->belongsTo(SealingChargeDestination::class);
    }

    public function taxImport()
    {
        return $this->belongsTo(TaxImport::class);
    }

    public function loadPort()
    {
        return $this->belongsTo(Port::class);
    }

    public function transshipmentPort()
    {
        return $this->belongsTo(Port::class);
    }

    public function destinationPort()
    {
        return $this->belongsTo(Port::class);
    }

}

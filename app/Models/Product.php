<?php

namespace App\Models;

use App\Models\Parties\Partner;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends BaseModel
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name',
        'type_commodity_id',
        'product_code',
        'vendor_product_code',
        'supplier_id',
        'hs_code',
        'unit_measure_id',
        'weight_uom',
        'packing_uom',
        'product_description',
        'vendor_product_description',
        'price',
        'unit_net_weight',
        'unit_gross_weight',

        'origin_country_id',
        'purchasing_currency_id',
        'selling_currency_id',
    ];

    private static function leftJoinRelations(): Builder
    {
        return self::query()
            ->leftJoin('countries', 'countries.id', '=', 'products.origin_country_id')
            ->leftJoin('partners', 'partners.id', '=', 'products.supplier_id')
            ->leftJoin('unit_measures', 'unit_measures.id', '=', 'products.unit_measure_id')
            ->leftJoin('type_of_commodities', 'type_of_commodities.id', '=', 'products.type_commodity_id')
            ->leftJoin('currencies as purchase_currency', 'purchase_currency.id', '=', 'products.purchasing_currency_id')
            ->leftJoin('currencies  as sale_currency', 'sale_currency.id', '=', 'products.selling_currency_id');
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoinRelations()
            ->select('products.*')
            ->groupBy('products.id')
            ->with([
                'country',
                'attachments',
                'purchasingCurrency',
                'sellingCurrency',
                'supplier',
                'typeOfCommodity',
                'unitMeasure',
            ]);

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'origin_country_id');
    }

    public function purchasingCurrency()
    {
        return $this->belongsTo(Currency::class, 'purchasing_currency_id');
    }

    public function sellingCurrency()
    {
        return $this->belongsTo(Currency::class, 'selling_currency_id');
    }

    public function typeOfCommodity()
    {
        return $this->belongsTo(TypeOfCommodity::class,'type_commodity_id');
    }
    public function supplier()
    {
        return $this->belongsTo(Partner::class);
    }

    public function unitMeasure()
    {
        return $this->belongsTo(UnitMeasure::class);
    }
}

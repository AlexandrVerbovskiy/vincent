<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'type_commodity',
        'product_code',
        'vendor_product_code',
        'suppliers',
        'hs_code',
        'weight_uom',
        'packing_uom',
        'product_description',
        'vendor_product_description',
        'prices',
        'unit_net_weight',
        'unit_gross_weight',
        'origin_country_id',
        'purchasing_currency_id',
        'selling_currency_id',
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('countries', 'countries.id', '=', 'products.origin_country_id')
            ->select(
                'products.*',
                'countries.name as country_name',
            )
            ->groupBy('products.id')
            ->with('country', 'attachments','purchasingCurrency','sellingCurrency');

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                $query->orWhere($column, 'LIKE', "%$value%");
            }
        }

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class,'origin_country_id');
    }

    public function purchasingCurrency()
    {
        return $this->belongsTo(Currency::class,'purchasing_currency_id');
    }

    public function sellingCurrency()
    {
        return $this->belongsTo(Currency::class,'selling_currency_id');
    }

}

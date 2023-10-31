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
            ->leftJoin('currencies as purchase_currency', 'purchase_currency.id', '=', 'products.purchasing_currency_id')
            ->leftJoin('currencies  as sale_currency', 'sale_currency.id', '=', 'products.selling_currency_id')
            ->select('products.*')
            ->groupBy('products.id')
            ->with('country', 'attachments','purchasingCurrency','sellingCurrency');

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

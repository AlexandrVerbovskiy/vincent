<?php

namespace App\Models\Parties;

use App\Models\City;
use App\Models\Country;
use App\Models\Street;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Buyer extends Model
{
    use HasFactory;

    protected $table = 'buyers';

    protected $fillable = [
        'code',
        'name',
        'city_id',
        'country_id',
        'email',
        'phone',
        'fax',
        'other_information',
        'sales_term',
        'internal_note',
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::select('buyers.*')
            ->join('buyer_street', 'buyers.id', '=', 'buyer_street.buyer_id')
            ->join('streets', 'streets.id', '=', 'buyer_street.street_id')
            ->join('cities', 'cities.id', '=', 'buyers.city_id')
            ->join('countries', 'countries.id', '=', 'buyers.country_id')
            ->select(
                'buyers.*',
                'cities.name as city_name',
                'countries.name as country_name',
                DB::raw('GROUP_CONCAT(streets.name) as street_names')
            )
            ->groupBy('buyers.id','buyers.code','buyers.name');

        if (!empty($options['searchValue'])){
            $orConditions = [];

            foreach ($options['searchValue'] as $column => $value) {
                $orConditions[] = "$column LIKE '%$value%'";
            }

            $query->havingRaw(implode(' OR ', $orConditions));
        }

//        dd($query->orderBy($options['sortBy'], $options['sortType'])->toSql());

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function streets()
    {
        return $this->belongsToMany(Street::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}

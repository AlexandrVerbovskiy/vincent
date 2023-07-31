<?php

namespace App\Models\Parties;

use App\Models\City;
use App\Models\Country;
use App\Models\Street;
use App\Models\Type;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Party extends Model
{
    use HasFactory;

    protected $table = 'parties';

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

        $query = self::select('parties.*')
            ->with('types')
            ->join('party_street', 'parties.id', '=', 'party_street.party_id')
            ->join('streets', 'streets.id', '=', 'party_street.street_id')
            ->join('cities', 'cities.id', '=', 'parties.city_id')
            ->join('countries', 'countries.id', '=', 'parties.country_id')
            ->leftJoin('party_type', 'parties.id', '=', 'party_type.party_id')
            ->leftJoin('types', 'types.id', '=', 'party_type.type_id')
            ->select(
                'parties.*',
                'cities.name as city_name',
                'countries.name as country_name',
                DB::raw('GROUP_CONCAT(streets.name) as street_names'),
                DB::raw('GROUP_CONCAT(types.title) as type_names')
            )
            ->groupBy('parties.id');

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                $query->orWhere($column,'LIKE',"%$value%");
            }

            if (!empty($options['checkBoxes'])) {
                foreach ($options['checkBoxes'] as $column => $condition) {
                    if ($condition === true){
                        $query->where("types.title",'LIKE',"%$column%");
                    }
                }
            }
        }else{
            if (!empty($options['checkBoxes']) && in_array(true, $options['checkBoxes'])) {
                foreach ($options['checkBoxes'] as $column => $condition) {
                    if ($condition){
                        $query->orWhere("types.title",'LIKE',"%$column%");
                    }
                }
            }
        }

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public static function getAllWithFilterTest(array $options)
    {
        $query = Party::with('types', 'city', 'country', 'streets');

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                $query->orWhere($column,'LIKE',"%$value%");
            }

            if (!empty($options['checkBoxes'])) {
                foreach ($options['checkBoxes'] as $column => $condition) {
                    if ($condition === true){
                        $query->where("types.title",'LIKE',"%$column%");
                    }
                }
            }
        }else{
            if (!empty($options['checkBoxes']) && in_array(true, $options['checkBoxes'])) {
                foreach ($options['checkBoxes'] as $column => $condition) {
                    if ($condition){
                        $query->orWhere("types.title",'LIKE',"%$column%");
                    }
                }
            }
        }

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

    public function types()
    {
        return $this->belongsToMany(Type::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}

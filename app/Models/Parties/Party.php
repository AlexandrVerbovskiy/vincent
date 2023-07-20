<?php

namespace App\Models\Parties;

use App\Models\City;
use App\Models\Country;
use App\Models\Street;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    use HasFactory;

    protected $table = 'parties_template';

    protected $fillable = [
        'code',
        'name',
        'city_id',
        'country_id',
        'street_id',
        'email',
        'phone',
        'fax',
        'other_information',
        'sales_term',
        'internal_note',
    ];

    public function city()
    {
        return $this->belongsTo(City::class);
    }
    public function street()
    {
        return $this->belongsTo(Street::class);
    }
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}

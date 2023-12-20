<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class DestinationLandFreight extends Model
{
    use HasFactory;

    protected $table = 'destination_land_freights';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createOrUpdateAndGetId(Request $request): null|int
    {
        if ($request->validated('rate.destination_land_freight')) {
            return self::firstOrCreate([
                'value' => $request->validated('rate.destination_land_freight.value'),
                'charge_unit_id' => $request->has('rate.destination_land_freight.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('rate.destination_land_freight.charge_unit')])->id :
                    null,
            ])->id;
        } else {
            return null;
        }
    }

    public static function createAndGetId(array $array): null|int
    {
        if (
            key_exists('destination_land_freight', $array) &&
            !empty($array['destination_land_freight']) &&
            !is_string($array['destination_land_freight'])
        ) {
            return self::firstOrCreate([
                'value' => $array['destination_land_freight'],
                'charge_unit_id' => ChargeUnit::firstOrCreate(['name' => 'PER CONTAINER'])->id
            ])->id;
        } else {
            return null;
        }
    }

    public function chargeUnit()
    {
        return $this->belongsTo(ChargeUnit::class);
    }
}

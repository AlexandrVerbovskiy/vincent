<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class DestinationThc extends Model
{
    use HasFactory;

    protected $table = 'destination_thcs';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createOrUpdateAndGetId(Request $request): null|int
    {
        if ($request->validated('rate.destination_thc')) {
            return self::firstOrCreate([
                'value' => $request->validated('rate.destination_thc.value'),
                'charge_unit_id' => $request->has('rate.destination_thc.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('rate.destination_thc.charge_unit')])->id :
                    null,
            ])->id;
        } else {
            return null;
        }
    }

    public static function createAndGetId(array $array): null|int
    {
        if (
            key_exists('destination_thc', $array) &&
            !empty($array['destination_thc']) &&
            !is_string($array['destination_thc'])
        ) {
            return self::firstOrCreate([
                'value' => $array['destination_thc'],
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

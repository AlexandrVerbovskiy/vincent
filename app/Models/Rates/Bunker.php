<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Bunker extends Model
{
    use HasFactory;

    protected $table = 'bunkers';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createAndGetId(array $array): null|int
    {
        if (
            key_exists('bunker', $array) &&
            !empty($array['bunker']) &&
            !is_string($array['bunker'])
        ) {
            return self::firstOrCreate([
                'value' => $array['bunker'],
                'charge_unit_id' => ChargeUnit::firstOrCreate(['name' => 'PER CONTAINER'])->id
            ])->id;
        } else {
            return null;
        }
    }
    public static function createOrUpdateAndGetId(Request $request): null|int
    {
        if ($request->validated('rate.bunker')) {
            return self::firstOrCreate([
                'value' => $request->validated('rate.bunker.value'),
                'charge_unit_id' =>
                    $request->has('rate.bunker.charge_unit') ?
                        ChargeUnit::firstOrCreate(['name' => $request->validated('rate.bunker.charge_unit')])->id :
                        null,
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

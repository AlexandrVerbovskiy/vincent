<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class LocalSupplementaryChargeDest extends Model
{
    use HasFactory;

    protected $table = 'local_supplementary_charge_dests';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createOrUpdateAndGetId(Request $request): null|int
    {
        if ($request->validated('rate.local_supplementary_charge_dest')) {
            return self::firstOrCreate([
                'value' => $request->validated('rate.local_supplementary_charge_dest.value'),
                'charge_unit_id' => $request->has('rate.local_supplementary_charge_dest.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('rate.local_supplementary_charge_dest.charge_unit')])->id :
                    null,
            ])->id;
        } else {
            return null;
        }
    }

    public static function createAndGetId(array $array): null|int
    {
        if (
            key_exists('local_supplementary_charge_dest', $array) &&
            !empty($array['local_supplementary_charge_dest']) &&
            !is_string($array['local_supplementary_charge_dest'])
        ) {
            return self::firstOrCreate([
                'value' => $array['local_supplementary_charge_dest'],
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

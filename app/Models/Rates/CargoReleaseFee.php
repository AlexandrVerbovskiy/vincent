<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CargoReleaseFee extends Model
{
    use HasFactory;

    protected $table = 'cargo_release_fees';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createOrUpdateAndGetId(Request $request): null | int
    {
        if ($request->validated('rate.cargo_release_fee')) {
            return self::firstOrCreate([
                'value' => $request->validated('rate.cargo_release_fee.value'),
                'charge_unit_id' => $request->has('rate.cargo_release_fee.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('rate.cargo_release_fee.charge_unit')])->id :
                    null,
            ])->id;
        } else {
            return null;
        }
    }

    public static function createAndGetId(array $array): null|int
    {
        if (
            key_exists('cargo_release_fee', $array) &&
            !empty($array['cargo_release_fee']) &&
            !is_string($array['cargo_release_fee'])
        ) {
            return self::firstOrCreate([
                'value' => $array['cargo_release_fee'],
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

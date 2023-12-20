<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Othc extends Model
{
    use HasFactory;

    protected $table = 'othcs';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createOrUpdateAndGetId(Request $request): null | int
    {
        if ($request->validated('rate.othc')) {
            return self::firstOrCreate([
                'value' => $request->validated('rate.othc.value'),
                'charge_unit_id' => $request->has('rate.othc.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('rate.othc.charge_unit')])->id :
                    null,
            ])->id;
        } else {
            return null;
        }
    }

    public static function createAndGetId(array $array): null|int
    {
        if (
            key_exists('othc', $array) &&
            !empty($array['othc']) &&
            !is_string($array['othc'])
        ) {
            return self::firstOrCreate([
                'value' => $array['othc'],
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

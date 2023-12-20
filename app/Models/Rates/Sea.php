<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Sea extends Model
{
    use HasFactory;

    protected $table = 'seas';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createOrUpdateAndGetId(Request $request): null|int
    {
        if ($request->validated('rate.sea')) {
            return self::firstOrCreate([
                'value' => $request->validated('rate.sea.value'),
                'charge_unit_id' => $request->has('rate.sea.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('rate.sea.charge_unit')])->id :
                    null,
            ])->id;
        } else {
            return null;
        }
    }

    public static function createAndGetId(array $array): null|int
    {
        if (
            key_exists('sea', $array) &&
            !empty($array['sea']) &&
            !is_string($array['sea'])
        ) {
            return self::firstOrCreate([
                'value' => $array['sea'],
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

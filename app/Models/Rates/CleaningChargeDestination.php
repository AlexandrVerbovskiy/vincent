<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CleaningChargeDestination extends Model
{
    use HasFactory;

    protected $table = 'cleaning_charge_destinations';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createOrUpdateAndGetId(Request $request): null | int
    {
        if ($request->validated('rate.cleaning_charge_destination')) {
            return self::firstOrCreate([
                'value' => $request->validated('rate.cleaning_charge_destination.value'),
                'charge_unit_id' => $request->has('rate.cleaning_charge_destination.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('rate.cleaning_charge_destination.charge_unit')])->id :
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

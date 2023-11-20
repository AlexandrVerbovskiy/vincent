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
        if ($request->has('othc')) {
            return self::firstOrCreate([
                'value' => $request->validated('othc.value'),
                'charge_unit_id' => $request->has('othc.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('othc.charge_unit')])->id :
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

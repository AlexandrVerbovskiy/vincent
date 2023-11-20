<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class EmsScc extends Model
{
    use HasFactory;

    protected $table = 'ems_sccs';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createOrUpdateAndGetId(Request $request): null | int
    {
        if ($request->has('ems_scc')) {
            return self::firstOrCreate([
                'value' => $request->validated('ems_scc.value'),
                'charge_unit_id' => $request->has('ems_scc.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('ems_scc.charge_unit')])->id :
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

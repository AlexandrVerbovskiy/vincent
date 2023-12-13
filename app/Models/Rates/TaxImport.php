<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class TaxImport extends Model
{
    use HasFactory;

    protected $table = 'tax_imports';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createOrUpdateAndGetId(Request $request): null|int
    {
        if ($request->validated('rate.tax_import')) {
            return self::firstOrCreate([
                'value' => $request->validated('rate.tax_import.value'),
                'charge_unit_id' => $request->has('rate.tax_import.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('rate.tax_import.charge_unit')])->id :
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

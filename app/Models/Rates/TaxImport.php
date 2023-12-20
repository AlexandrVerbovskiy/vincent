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

    public static function createAndGetId(array $array): null|int
    {
        if (
            key_exists('tax_import', $array) &&
            !empty($array['tax_import']) &&
            !is_string($array['tax_import'])
        ) {
            return self::firstOrCreate([
                'value' => $array['tax_import'],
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

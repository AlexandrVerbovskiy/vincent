<?php

namespace App\Models\Rates;

use App\Models\ChargeUnit;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class CustomsDocFeeDestination extends Model
{
    use HasFactory;

    protected $table = 'customs_doc_fee_destinations';

    protected $with = ['chargeUnit'];

    protected $fillable = [
        'value',
        'charge_unit_id',
    ];

    public static function createOrUpdateAndGetId(Request $request): null | int
    {
        if ($request->validated('rate.customs_doc_fee_destination')) {
            return self::firstOrCreate([
                'value' => $request->validated('rate.customs_doc_fee_destination.value'),
                'charge_unit_id' => $request->has('rate.customs_doc_fee_destination.charge_unit') ?
                    ChargeUnit::firstOrCreate(['name' => $request->validated('rate.customs_doc_fee_destination.charge_unit')])->id :
                    null,
            ])->id;
        } else {
            return null;
        }
    }

    public static function createAndGetId(array $array): null|int
    {
        if (
            key_exists('customs_doc_fee_destination', $array) &&
            !empty($array['customs_doc_fee_destination']) &&
            !is_string($array['customs_doc_fee_destination'])
        ) {
            return self::firstOrCreate([
                'value' => $array['customs_doc_fee_destination'],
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

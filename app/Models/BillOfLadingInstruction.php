<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillOfLadingInstruction extends Model
{
    use HasFactory;

    protected $table = 'bl_instructions';

    protected $fillable = [
        'hs_code',
        'description',
        'shipper_id',
        'consignee_id',
        'notify_party_id',
    ];
}

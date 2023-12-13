<?php

namespace App\Models\Preffixes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShipmentSchedulePrefix extends Model
{
    use HasFactory;

    protected $table = 'shipment_schedule_prefixes';

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'title',
    ];
}

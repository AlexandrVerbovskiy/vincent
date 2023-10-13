<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VesselCodeLiner extends Model
{
    use HasFactory;

    protected $table = 'vessel_code_liners';

    protected $fillable = [
        'code',
        'name',
        'imo',
    ];
}

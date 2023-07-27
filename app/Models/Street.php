<?php

namespace App\Models;

use App\Models\Parties\Buyer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Street extends Model
{
    use HasFactory;

    protected $table = 'streets';

    protected $fillable = [
        'name',
        'building_number',
        'postal_code',
    ];

    public function buyers()
    {
        return $this->belongsToMany(Buyer::class);
    }
}

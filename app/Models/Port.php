<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Port extends Model
{
    use HasFactory;

    protected $table = 'ports';

    protected $with = ['country'];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'name',
        'un_code',
        'status',
        'country_id',
        'port_country_name',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}

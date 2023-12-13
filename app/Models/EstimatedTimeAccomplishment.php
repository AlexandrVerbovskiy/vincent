<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstimatedTimeAccomplishment extends Model
{
    use HasFactory;

    protected $table = 'estimated_time_accomplishments';

    protected $fillable = [
        'quantity',
        'date',
    ];
}

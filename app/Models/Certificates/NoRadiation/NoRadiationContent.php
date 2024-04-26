<?php

namespace App\Models\Certificates\NoRadiation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoRadiationContent extends Model
{
    use HasFactory;

    protected $table = 'no_radiation_certificate_contents';

    protected $fillable = [
        'title',
        'template'
    ];
}

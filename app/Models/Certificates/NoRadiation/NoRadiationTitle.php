<?php

namespace App\Models\Certificates\NoRadiation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoRadiationTitle extends Model
{
    use HasFactory;

    protected $table = 'no_radiation_certificate_titles';

    protected $fillable = [
        'title',
        'template',
    ];

}

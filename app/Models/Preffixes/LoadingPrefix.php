<?php

namespace App\Models\Preffixes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoadingPrefix extends Model
{
    use HasFactory;

    protected $table = 'loading_prefixes';

    protected $fillable = [
        'title',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoadingSuffix extends Model
{
    use HasFactory;

    protected $table = 'loading_suffixes';

    protected $fillable = [
        'name',
    ];
}

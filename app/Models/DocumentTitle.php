<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentTitle extends Model
{
    use HasFactory;

    protected $table = 'document_titles';

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}

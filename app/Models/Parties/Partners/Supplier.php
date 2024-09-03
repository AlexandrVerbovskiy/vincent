<?php

namespace App\Models\Parties\Partners;

use App\Models\Parties\Partner;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'suppliers';

    public static function all($columns = ['*'])
    {
        return Partner::whereHas('supplier')->get($columns);
    }
}

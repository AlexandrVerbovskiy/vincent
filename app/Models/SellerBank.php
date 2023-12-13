<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerBank extends Model
{
    use HasFactory;

    protected $table = 'seller_banks';

    protected $fillable = [
        'title',
        'bank_name',
        'account_number',
        'swift_code',
        'address',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $with = ['paymentType'];

    protected $fillable = [
        'name',
        'deposit',
        'next_payment_1',
        'next_payment_2',
        'next_payment_3',
        'next_payment_4',
        'next_payment_5',
        'balance',
        'payment_count',
        'payment_type_id',
        'payment_suffix',
        'description',
    ];

    public function paymentType()
    {
       return $this->hasOne(PaymentType::class, 'id', 'payment_type_id');
    }
}

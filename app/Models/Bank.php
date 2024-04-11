<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use function Symfony\Component\String\b;

class Bank extends Model
{
    use HasFactory;

    protected $table = 'banks';

    protected $fillable = [
        'title',
        'bank_name',
        'account_number',
        'swift_code',
        'address',
    ];

    public static function getById(int|string $id): Bank|null
    {
        return self::find($id);
    }

    public static function updateById(array $data): bool
    {
        $bank = self::getById($data['id']);
        $bank->update($data);

        return $bank->save();
    }
}

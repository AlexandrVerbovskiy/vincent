<?php

namespace App\Models\LogisticQuotes;

use App\Models\RateInformation;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingLineQuote extends Model
{
    use HasFactory;

    protected $table = 'shipping_line_quotes';

    protected $fillable = [
        'shipping_line_code',
        'shipping_line_name',
        'email',
        'phone',
        'description',
        'rate_information_id',
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::select('shipping_line_quotes.*')
            ->groupBy('shipping_line_quotes.id')
            ->with('rateInformation');

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                $query->orWhere($column, 'LIKE', "%$value%");
            }
        }

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function rateInformation()
    {
        return $this->belongsTo(RateInformation::class);
    }
}

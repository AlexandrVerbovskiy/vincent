<?php

namespace App\Models\LogisticQuotes;

use App\Models\RateInformation;
use App\Models\ShippingCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingLineQuote extends Model
{
    use HasFactory;

    protected $table = 'shipping_line_quotes';

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'shipping_company_id',
        'rate_information_id',
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('shipping_companies', 'shipping_companies.id', '=', 'shipping_line_quotes.shipping_company_id')
            ->leftJoin('rate_informations', 'rate_informations.id', '=', 'shipping_line_quotes.rate_information_id')
            ->select(
                'shipping_line_quotes.*',
                'shipping_companies.name',
                'shipping_companies.phone',
                'shipping_companies.email',
                'rate_informations.transshipment_port_name',
                'rate_informations.transshipment_port_code',
                'rate_informations.load_port_code',
                'rate_informations.load_port_name',
                'rate_informations.container_type',
            )
            ->groupBy('shipping_line_quotes.id')
            ->with('rateInformation.commodity','shippingCompany');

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
    public function shippingCompany()
    {
        return $this->belongsTo(ShippingCompany::class);
    }
}

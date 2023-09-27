<?php

namespace App\Models\LogisticQuotes;

use App\Models\Attachment;
use App\Models\Note;
use App\Models\TransportCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandTransportQuote extends Model
{
    use HasFactory;

    protected $table = 'land_transport_quotes';

    protected $fillable = [
        'transport_company_id',
        'rate_start_date',
        'rate_end_date',


        'item_id',
    ];

    protected $casts = [
        'rate_start_date'  => 'date:d-m-Y',
        'rate_end_date'  => 'date:d-m-Y',
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('transport_companies', 'transport_companies.id', '=', 'land_transport_quotes.transport_company_id')
            ->select(
                'land_transport_quotes.*',
                'transport_companies.name as transport_company_name',
            )
            ->groupBy('land_transport_quotes.id')
            ->with('attachments', 'item.note', 'transportCompany');

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                $query->orWhere($column, 'LIKE', "%$value%");
            }
        }

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function items()
    {
        return $this->hasMany(LandTransportQuoteItem::class, 'id', 'item_id');
    }

    public function item()
    {
        return $this->belongsTo(LandTransportQuoteItem::class, 'item_id', 'id');
    }

    public function transportCompany()
    {
        return $this->belongsTo(TransportCompany::class, 'transport_company_id', 'id');
    }
}

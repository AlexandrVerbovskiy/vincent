<?php

namespace App\Models\LogisticQuotes;

use App\Models\Attachment;
use App\Models\Note;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandTransportQuote extends Model
{
    use HasFactory;

    protected $table = 'land_transport_quotes';

    protected $fillable = [
        'quote_number',
        'transport_company',
        'rate_start_date',
        'rate_end_date',
        'item_id',
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::select('land_transport_quotes.*')
            ->groupBy('land_transport_quotes.id')
            ->with('attachments','item.note');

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
        return $this->hasMany(LandTransportQuoteItem::class,'id','item_id');
    }

    public function item()
    {
        return $this->belongsTo(LandTransportQuoteItem::class,'item_id','id');
    }
}

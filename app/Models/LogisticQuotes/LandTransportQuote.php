<?php

namespace App\Models\LogisticQuotes;

use App\Models\Attachment;
use App\Models\BaseModel;
use App\Models\Note;
use App\Models\TransportCompany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandTransportQuote extends BaseModel
{
    use HasFactory;

    protected $table = 'land_transport_quotes';

    protected $fillable = [
        'note_id',
        'transport_company_id',

        'quote_number',
        'rate_start_date',
        'rate_end_date',
        'site',
        'suburb',
        'equipment',
        'transport_rate',
        'wharf_fee',
        'fuel_surcharge',
        'energy_surcharge',
        'booking_fee',
        'container_chain_fee',
        'other_fee',
        'total_rate_before_au_gst',
        'total_rate_after_au_gst',
    ];

    private static function leftJoinRelations(): Builder
    {
        return self::query()->leftJoin('transport_companies', 'transport_companies.id', '=', 'land_transport_quotes.transport_company_id');
    }

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoinRelations()
            ->select('land_transport_quotes.*')
            ->groupBy('land_transport_quotes.id')
            ->with('attachments', 'note', 'transportCompany');

        $query = self::searchByFilterValues($options, $query);

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function landTransportQuote()
    {
        return $this->hasMany(LandTransportQuote::class, 'id', 'id');
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function note()
    {
        return $this->belongsTo(Note::class, 'note_id', 'id');
    }

    public function transportCompany()
    {
        return $this->belongsTo(TransportCompany::class, 'transport_company_id', 'id');
    }
}

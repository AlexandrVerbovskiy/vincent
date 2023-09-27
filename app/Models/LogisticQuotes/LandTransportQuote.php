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
        'note_id',
        'transport_company_id',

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
            ->with('attachments', 'note', 'transportCompany');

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

    public function note()
    {
        return $this->belongsTo(Note::class,'note_id','id');
    }

    public function transportCompany()
    {
        return $this->belongsTo(TransportCompany::class, 'transport_company_id', 'id');
    }

    public function updateWithNote(array $data)
    {
        $note = Note::firstOrCreate(
            [
                'id' => $data['note']['id']
            ],
            [
                'other_note' => $data['note']['text']
            ]
        );

        if(!$note->wasRecentlyCreated){
            $note->update([
                'other_note' => $data['note']['text'],
            ]);
        }else{
            $this->note_id = $note->id;
        }

        return $this->update($data);
    }
}

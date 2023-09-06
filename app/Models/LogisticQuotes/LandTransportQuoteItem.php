<?php

namespace App\Models\LogisticQuotes;

use App\Models\Note;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandTransportQuoteItem extends Model
{
    use HasFactory;

    protected $table = 'land_transport_quote_items';

    protected $fillable = [
        'item_number',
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
        'note_id',
    ];

    public static function store(array $data)
    {
        if ($data['note']) {
            $note = Note::create([
                'other_note' => $data['note']
            ]);
            $data['note_id'] = $note->id;
        }

        $item = self::create($data);

        if ($item) {
            return $item;
        } else {
            return null;
        }
    }

    public function note()
    {
        return $this->belongsTo(Note::class);
    }
}

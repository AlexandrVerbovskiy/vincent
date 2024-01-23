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

//    protected $casts = [
//        'rate_start_date' => 'date:d-m-Y',
//        'rate_end_date' => 'date:d-m-Y',
//    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('transport_companies', 'transport_companies.id', '=', 'land_transport_quotes.transport_company_id')
            ->select('land_transport_quotes.*')
            ->groupBy('land_transport_quotes.id')
            ->with('attachments', 'note', 'transportCompany');

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                if (str_contains($column, '.')) {
                    // Split the column by dot and get the table and field names
                    $relations = explode('.', $column);

                    //  if model has not relation has not
                    if (count($relations) <= 2) {
                        $relation = $relations[0];
                        $field = $relations[1];

                        $query->orWhereHas($relation, function ($query) use ($field, $value) {
                            $query->where($field, 'LIKE', "%$value%");
                        });
                    } else {
                        for ($i = 0; $i < count($relations) - 2; $i++) {
                            $currentRelation = $relations[$i];
                            $nextRelation = $relations[$i + 1];
                            $field = $relations[count($relations) - 1];

                            $query->orWhereHas($currentRelation, function ($query) use ($field, $value, $nextRelation) {
                                $query->whereHas($nextRelation, function ($query) use ($field, $value) {
                                    $query->where($field, 'LIKE', "%$value%");
                                });
                            });
                        }
                    }
                } else {
                    // If there's no dot in the column name, perform a regular OR condition
                    $query->orWhere($column, 'LIKE', "%$value%");
                }
            }
        }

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

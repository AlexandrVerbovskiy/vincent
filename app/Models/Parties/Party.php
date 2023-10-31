<?php

namespace App\Models\Parties;

use App\Models\Attachment;
use App\Models\City;
use App\Models\Country;
use App\Models\Note;
use App\Models\Street;
use App\Models\Type;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Party extends Model
{
    use HasFactory;
    protected $table = 'parties';

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
    protected $fillable = [
        'code',
        'name',
        'city_id',
        'country_id',
        'email',
        'phone',
        'fax',
        'other_information',
        'sales_term',
        'post_code',
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('party_street', 'parties.id', '=', 'party_street.party_id')
            ->leftJoin('party_type', 'parties.id', '=', 'party_type.party_id')
            ->leftJoin('types', 'types.id', '=', 'party_type.type_id')
            ->leftJoin('streets', 'streets.id', '=', 'party_street.street_id')
            ->leftJoin('cities', 'cities.id', '=', 'parties.city_id')
            ->leftJoin('countries', 'countries.id', '=', 'parties.country_id')
            ->select(
                'parties.*',
                'cities.name as city_name',
                'countries.name as country_name',
                DB::raw('GROUP_CONCAT(DISTINCT streets.name) as street_names'),
                DB::raw('GROUP_CONCAT(DISTINCT types.title) as type_names'),
            )
            ->groupBy('parties.id')
            ->with('types','country','city','streets','note','attachments');

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                if (str_contains($column, '.')) {
                    // Split the column by dot and get the table and field names
                    $relations = explode('.', $column);

                    //  if model has not relation has not
                    if (count($relations) <= 2){
                        $relation = $relations[0];
                        $field = $relations[1];

                        $query->orWhereHas($relation, function ($query) use ($field, $value) {
                            $query->where($field, 'LIKE', "%$value%");
                        });
                    }else{
                        for($i = 0; $i < count($relations) - 2; $i++){
                            $currentRelation = $relations[$i];
                            $nextRelation = $relations[$i + 1];
                            $field = $relations[count($relations) - 1];

                            $query->orWhereHas($currentRelation, function ($query) use ($field, $value,$nextRelation) {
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

            if (!empty($options['checkBoxes'])) {
                foreach ($options['checkBoxes'] as $column => $condition) {
                    if ($condition === true){
                        $query->where("types.title",'LIKE',"%$column%");
                    }
                }
            }
        }else{
            if (!empty($options['checkBoxes']) && in_array(true, $options['checkBoxes'])) {
                foreach ($options['checkBoxes'] as $column => $condition) {
                    if ($condition){
                        $query->orWhere("types.title",'LIKE',"%$column%");
                    }
                }
            }
        }

        return $query->orderBy($options['sortBy'], $options['sortType']);
    }

    public function party()
    {
        return $this->belongsTo(Party::class,'id','id');
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }

    public function note()
    {
        return $this->belongsTo(Note::class);
    }

    public function streets()
    {
        return $this->belongsToMany(Street::class);
    }

    public function types()
    {
        return $this->belongsToMany(Type::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function createNote(array|null $internalNote)
    {
        if (!empty($internalNote) && $internalNote){
            $note = Note::create($internalNote);

            $this->note_id = $note->id;
            return $this->save();
        }
    }

    public function updateNote(array|null $internalNote)
    {
        if ($internalNote){
            $internalNote['other_note'] = htmlspecialchars($internalNote['other_note']);

            if ($internalNote['id']){
                $note = Note::find($internalNote['id']);

                $note->update($internalNote);
                return $note->save();
            }

            $note = Note::create($internalNote);
            $this->note_id = $note->id;
            return $this->save();
        }
    }

    public function attachStreets(string|null $streetNames)
    {
        if ($streetNames){
            $streetNames = explode(',', $streetNames);

            $streets = collect($streetNames)->map(function ($streetName){
                return Street::firstOrCreate(['name' => $streetName]);
            });

            $this->streets()->sync($streets->pluck('id')->toArray());
        }else{
            $this->streets()->detach();
        }

        return  true;
    }

}

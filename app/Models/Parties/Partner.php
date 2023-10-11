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

class Partner extends Model
{
    use HasFactory;

    protected $table = 'partners';

    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'partner_code',
        'name',
        'city_id',
        'country_id',
        'email',
        'phone',
        'fax',
        'other_information',
        'sales_term',
        'post_code'
    ];

    public static function getAllWithFilter(array $options)
    {
        $query = self::leftJoin('partner_street', 'partners.id', '=', 'partner_street.partner_id')
            ->leftJoin('partner_type', 'partners.id', '=', 'partner_type.partner_id')
            ->leftJoin('types', 'types.id', '=', 'partner_type.type_id')
            ->leftJoin('streets', 'streets.id', '=', 'partner_street.street_id')
            ->leftJoin('cities', 'cities.id', '=', 'partners.city_id')
            ->leftJoin('countries', 'countries.id', '=', 'partners.country_id')
            ->select(
                'partners.*',
                'cities.name as city_name',
                'countries.name as country_name',
                DB::raw('GROUP_CONCAT(DISTINCT streets.name) as street_names'),
                DB::raw('GROUP_CONCAT(DISTINCT types.title) as type_names'),
            )
            ->groupBy('partners.id')
            ->with('types','country','city','streets','note','attachments');

        if (!empty($options['searchValue'])) {
            foreach ($options['searchValue'] as $column => $value) {
                $query->orWhere($column,'LIKE',"%$value%");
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

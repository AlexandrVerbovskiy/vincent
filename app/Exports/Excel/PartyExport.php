<?php

namespace App\Exports\Excel;

use App\Models\Parties\Party;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PartyExport implements FromCollection, WithHeadings, WithMapping
{
    private $sortBy;
    private $sortType;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function __construct(string $sortType = 'asc', string $sortBy = 'Name')
    {
        $this->sortBy = $sortBy;
        $this->sortType = $sortType;
    }

    public function collection()
    {
        return Party::join('countries', 'countries.id', '=', 'parties_template.country_id')
            ->join('cities', 'cities.id', '=', 'parties_template.city_id')
            ->join('streets', 'streets.id', '=', 'parties_template.street_id')
            ->select('parties_template.*', 'countries.name as country_name','cities.name as city_name','streets.name as street_name')
            ->orderBy($this->sortBy, $this->sortType)
            ->get();
    }

    public function headings(): array
    {
        // Заголовки для столбцов в Excel
        return ['Code', 'Name', 'City', 'Country', 'Street', 'Email', 'Phone', 'Fax', 'Sales Term', 'Create Date'];
    }

    public function map($model): array
    {
        return [
            $model->code,
            $model->name,
            $model->city_name,
            $model->country_name,
            $model->street_name,
            $model->email,
            $model->phone,
            $model->fax,
            $model->sales_term,
            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

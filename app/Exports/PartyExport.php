<?php

namespace App\Exports;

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
    public function __construct(string $sortType, string $sortBy)
    {
        $this->sortBy = $sortBy;
        $this->sortType = $sortType;
    }

    public function collection()
    {
        if ($this->sortType && $this->sortBy){
            if ($this->sortType == 'desc') {
                $collection = Party::with('city', 'country', 'street')->get()->sortByDesc($this->sortBy);
            }else{
                $collection = Party::with('city', 'country', 'street')->get()->sortBy($this->sortBy);
            }
        }else{
            $collection = Party::with('city', 'country', 'street')->get();
        }

        return $collection;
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
            $model->city->name,
            $model->country->name,
            $model->street->name,
            $model->email,
            $model->phone,
            $model->fax,
            $model->sales_term,
            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

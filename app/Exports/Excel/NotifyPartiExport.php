<?php

namespace App\Exports\Excel;

use App\Models\Parties\NotifyParti;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class NotifyPartiExport implements FromCollection, WithHeadings, WithMapping
{
    private array $sortOptions;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function __construct(array $sortOptions)
    {
        $this->sortOptions = $sortOptions;
    }

    public function collection()
    {
        return NotifyParti::getAllWithFilter($this->sortOptions)->get();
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
            $model->street_names,
            $model->email,
            $model->phone,
            $model->fax,
            $model->sales_term,
            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

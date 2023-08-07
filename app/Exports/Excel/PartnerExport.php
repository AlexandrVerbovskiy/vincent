<?php

namespace App\Exports\Excel;

use App\Models\Parties\Partner;
use App\Models\Parties\Party;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PartnerExport implements FromCollection, WithHeadings, WithMapping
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
        return Partner::getAllWithFilter($this->sortOptions)->get();
    }

    public function headings(): array
    {
        // Заголовки для столбцов в Excel
        return ['Partner Code', 'Name', 'City', 'Country', 'Street', 'Email', 'Phone', 'Fax', 'Sales Term', 'Create Date'];
    }

    public function map($model): array
    {
        return [
            $model->partner_code,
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

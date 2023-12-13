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
        return [
            'Partner Code',
            'Name',
            'City',
            'Country',
            'Post Code',
            'Street',
            'Email',
            'Phone',
            'Fax',
            'Sales Term',
            'Party Type',
            'Create Date',
        ];
    }

    public function map($model): array
    {

        $types = [];

        foreach ($model->types as $type) {
            if (isset($type->title)) {
                $types[] = $type->title;
            }
        }

        $typesString = implode(', ', $types);

        return [
            $model->partner_code,
            $model->name,
            $model->city_name,
            $model->country_name,
            $model->post_code,
            $model->street_names,
            $model->email,
            $model->phone,
            $model->fax,
            $model->sales_term,
            $typesString,
            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

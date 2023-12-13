<?php

namespace App\Exports\Excel;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductExport implements FromCollection, WithHeadings, WithMapping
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
        return Product::getAllWithFilter($this->sortOptions)->get();
    }

    public function headings(): array
    {
        // Заголовки для столбцов в Excel
        return [
            'Type Commodity',
            'Product Code',
            'Vendor Product Code',
            'Suppliers',
            'HS Code',
            'Weight (uom)',
            'Packing (uom)',
            'Product Description',
            'Vendor Product Description',
            'Prices',
            'Unit Net Weight',
            'Unit Gross Weight',

            'Origin Country',
            'Purchasing Currency',
            'Selling Currency',
            'Create Date',
        ];
    }

    public function map($model): array
    {
        return [
            $model->type_commodity,
            $model->product_code,
            $model->vendor_product_code,
            $model->suppliers,
            $model->hs_code,
            $model->weight_uom,
            $model->packing_uom,
            $model->product_description,
            $model->vendor_product_description,
            $model->prices,
            $model->unit_net_weight,
            $model->unit_gross_weight,

            $model->country ? $model->country->name : null,
            $model->purchasingCurrency ? $model->purchasingCurrency->code : null,
            $model->sellingCurrency ? $model->sellingCurrency->code : null,

            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

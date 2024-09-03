<?php

namespace App\Exports\Excel;

use App\Models\LogisticQuotes\LandTransportQuote;
use App\Models\Product;
use App\Models\SaleOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SaleOrderExport implements FromCollection, WithHeadings, WithMapping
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
        return SaleOrder::getAllWithFilter($this->sortOptions)->get();
    }

    public function headings(): array
    {
        // Заголовки для столбцов в Excel
        return [
            'TITLE',
            'CONTRACT NUMBER',
            'CONTRACT DATE',
            'BUYER',
            'SELLER',
            'COMMODITY',
            'TYPE OF COMMODITY',
            'QUANTITY',
            'QUANTITY TOLERANCE (%)',
            'CONTAINER',
            'UNIT PRICE',
            'CURRENCY',
            'UNIT MEASURE',
            'CONTRACT VALUE',
            'PORT LOADING',
            'PORT DESTINATION',
            'INCOTERM',
            'PACKING',
            'PAYMENT',
            'PAYMENT TERM',
            'ETA',
            'SHIPMENT SCHEDULE',
            'LOADING REQUIREMENT',
            'SELLER BANK',
            'CREATED AT',
        ];
    }

    public function map($model): array
    {
        $formattedEta = '';

        foreach ($model->etas as $eta) {
            $formattedEta .= $eta->quantity . $model->unitMeasure->name . $eta->date . "\n";
        }

        return [
            $model->title,
            $model->contract_number,
            $model->contract_date,
            $model->buyer ? $model->buyer->name : '',
            $model->seller ? $model->seller->name : '',
            formatModelFieldList($model->products,'name','commodity'),
            formatModelFieldList($model->products,'name','typeOfCommodity'),
            formatModelFieldList($model->products,'quantity'),
            $model->quantity_tolerance,
            $model->container ? $model->container->name : '',
            formatModelFieldList($model->products,'unit_price'),
            $model->currency ? $model->currency->code : '',
            $model->unitMeasure ? $model->unitMeasure->name : '',
            $model->contract_value,
            $model->portLoading ? $model->portLoading->name : '',
            $model->portDestination ? $model->portDestination->name : '',
            $model->portLoading ? $model->portLoading->name : '',
            $model->incoterm ? $model->incoterm->name : '',
            $model->packing ? $model->packing->name : '',
            $model->payment ? $model->payment->name : '',
            $model->paymentTerm ? $model->paymentTerm->name : '',
            rtrim($formattedEta),
            $model->shipment_schedule,
            $model->loading_requirement,
            $model->sellerBank ? $model->sellerBank->title : null ,

            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

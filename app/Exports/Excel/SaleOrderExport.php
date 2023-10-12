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
            'HEADING',
            'TITLE',
            'CONTRACT NUMBER',
            'BUYER',
            'SELLER',
            'COMMODITY',
            'QUANTITY',
            'QUANTITY TOLERANCE (%)',
            'CONTAINER',
            'UNIT PRICE',
            'CURRENCY',
            'UNIT MEASURE',
            'TOTAL VALUE',
            'CONTRACT VALUE',
            'PORT DISCHARGE',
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
            $model->heading,
            $model->title,
            $model->contract_number,
            $model->buyer->name,
            $model->seller->name,
            $model->commodity->name,
            $model->quantity,
            $model->quantity_tolerance,
            $model->container->name,
            $model->unit_price,
            $model->currency->code,
            $model->unitMeasure->name,
            $model->total_value,
            $model->contract_value,
            $model->portDischarge->name,
            $model->portDestination->name,
            $model->incoterm->name,
            $model->packing->name,
            $model->payment->name,
            $model->paymentTerm->name,
            rtrim($formattedEta),
            $model->shipment_schedule,
            $model->loading_requirement,
            $model->sellerBank->title,

            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

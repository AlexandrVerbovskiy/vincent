<?php

namespace App\Exports\Excel;

use App\Models\LogisticQuotes\LandTransportQuote;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SaleOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PurchaseOrderExport implements FromCollection, WithHeadings, WithMapping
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
        return PurchaseOrder::getAllWithFilter($this->sortOptions)->get();
    }

    public function headings(): array
    {
        // Заголовки для столбцов в Excel
        return [
            'HEADING',
            'PO NUMBER',
            'CONTRACT DATE',
            'BUYER',
            'SELLER',
            'COMMODITY',
            'QUANTITY',
            'QUANTITY TOLERANCE (%)',
            'CURRENCY',
            'UNIT PRICE',
            'PORT LOADING',
            'UNIT MEASURE',
            'ORIGIN COUNTRY',
            'INCOTERM',
            'PACKING',
            'PAYMENT',
            'PAYMENT TERM',
            'ETA',
            'LATEST DATE SHIPMENT',
            'LOADING',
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
            $model->po_number,
            $model->contract_date,
            $model->buyer ? $model->buyer->name : '',
            $model->seller ? $model->seller->name : '',
            $model->commodity ? $model->commodity->name : '',
            $model->quantity,
            $model->quantity_tolerance,
            $model->currency ? $model->currency->code : '',
            $model->unit_price,
            $model->portLoading ? $model->portLoading->name : '',
            $model->unitMeasure ? $model->unitMeasure->name : '',
            $model->originCountry ? $model->originCountry->name : '',
            $model->incoterm ? $model->incoterm->code : '',
            $model->packing ? $model->packing->name : '',
            $model->payment ? $model->payment->name : '',
            $model->paymentTerm ? $model->paymentTerm->name : '',
            rtrim($formattedEta),
            $model->latest_date_shipment,
            $model->loading,

            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

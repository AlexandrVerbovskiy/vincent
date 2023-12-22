<?php

namespace App\Exports\Excel;

use App\Models\Invoices\CommercialInvoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CommercialInvoiceExport implements FromCollection, WithHeadings, WithMapping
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
        return CommercialInvoice::getAllWithFilter($this->sortOptions)->get();
    }

    public function headings(): array
    {
        // Заголовки для столбцов в Excel
        return [
//            'LOGO',
            'TITLE',
            'INVOICE NUMBER',
            'INVOICE ISSUE DATE',
            'CONTRACT NUMBER',
            'BUYER',
            'EXPORTER',
            'CONSIGNEE',
            'NOTIFY PARTY',
            'SHIPPING COMPANY',
            'ORIGIN COUNTRY',
            'DESTINATION COUNTRY',
            // BILL OF LADING // ( none)
            'INCOTERM',
            // PAYMENT TERMS
            'VESSEL',
            'PORT LOADING',
            'PORT DESTINATION',
            'PORT DISCHARGE',
            'INSURED VALUE',
            'MARK',
            'NUMBER OF PACKING',
            'UNIT MEASURE',
            'DESCRIPTION OF GOODS',
            'NET CARGO WEIGHT',
            'UNIT PRICE',
            'TOTAL VALUE',
            'DEPOSIT PAID',
            'BALANCE DUE',
            'ETAS',
            'BANK',
            'ADDITIONAL INFORMATION',
            'LC NUMBER',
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
            $model->invoice_numer,
            $model->invoice_issue_date,
            $model->contract_number,

            $model->buyer ? $model->buyer->name : '',
            $model->exporter ? $model->exporter->name : '',
            $model->consignee ? $model->consignee->name : '',
            $model->notifyParty ? $model->notifyParty->name : '',
            $model->shippingCompany ? $model->shippingCompany->name : '',
            $model->originCountry ? $model->originCountry->name : '',
            $model->destinationCountry ? $model->destinationCountry->name : '',
            $model->incoterm ? $model->incoterm->name : '',
            $model->vessel ? $model->vessel->name : '',
            $model->portLoading ? $model->portLoading->name : '',
            $model->portDestination ? $model->portDestination->name : '',
            $model->portDischarge ? $model->portDischarge->name : '',

            $model->insured_value,
            $model->mark,
            $model->number_of_packing,

            $model->unitMeasure ? $model->unitMeasure->name : '',

            $model->description_of_goods,
            $model->net_cargo_weight,
            $model->unit_price,
            $model->total_value,
            $model->deposit_paid,
            $model->balance_due,

            rtrim($formattedEta),
            $model->bank ? $model->bank->bank_name : '',

            $model->additional_information,
            $model->lc_number,

            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

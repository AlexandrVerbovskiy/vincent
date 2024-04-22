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
            'EXPORT BENEFICIARY',
            'PHONE',
            'FAX',
            'EXPORT DECLARATION NUMBER',
            'INVOICE NUMBER',
            'IMPORT PERMIT NUMBER',
            'INVOICE ISSUE DATE',
            'CONTRACT NUMBER',
            'AGENT REFERENCE',
            'SS CO BKG',
            'CONSIGNEE',
            'BUYER',
            'SHIPPING COMPANY',
            'NOTIFY PARTY',
            'VESSEL',
            'PORT LOADING',
            'PORT DISCHARGE',
            'ORIGIN COUNTRY',
            'DESTINATION COUNTRY',
            'BL MAWB NUMBER',
            'TERMS DELIVERY PAYMENT',
            'FINAL DESTINATION',
            'INSURED VALUE',
            'SHIPPING MARK',
            'PACKAGES',
            'UNIT MEASURE',
            'COMMODITY',
            'PAYMENT',
            'DEPOSIT TERM',
            'UNIT PRICE',
            'TOTAL WEIGHT',
            'GST',
            'BANK',
            'CREATED_AT',
        ];
    }

    public function map($model): array
    {
        return [
            $model->exportBeneficiary ? $model->exportBeneficiary->name : '',
            $model->phone,
            $model->fax,
            $model->export_declaration_number,
            $model->invoice_number ? $model->prefix_invoice_number . $model->invoice_number  . $model->suffix_invoice_number : '',
            $model->import_permit_number,
            $model->invoice_issue_date,
            $model->contract_number,
            $model->agent_reference,
            $model->ss_co_bkg,
            $model->consignee ? $model->consignee->name : '',
            $model->buyer ? $model->buyer->name : '',
            $model->shippingCompany ? $model->shippingCompany->name : '',
            $model->notifyParty ? $model->notifyParty->name : '',
            $model->vessel ? $model->vessel->name : '',
            $model->portLoading ? $model->portLoading->name : '',
            $model->portDischarge ? $model->portDischarge->name : '',
            $model->originCountry ? $model->originCountry->name : '',
            $model->destinationCountry ? $model->destinationCountry->name : '',
            $model->bl_mawb_number,
            $model->terms_delivery_payment,
            $model->finalDestination ? $model->finalDestination->name : '',
            $model->insured_value,
            $model->shipping_mark,
            $model->packages,
            $model->unitMeasure ? $model->unitMeasure->name : '',
            $model->commodity ? $model->commodity->name : '',
            $model->payment ? $model->payment->name : '',
            $model->depositTerm ? $model->depositTerm->name : '',
            $model->unit_price,
            $model->total_weight,
            $model->gst,
            $model->bank ? $model->bank->name : '',
            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

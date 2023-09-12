<?php

namespace App\Exports\Excel;

use App\Models\LogisticQuotes\LandTransportQuote;
use App\Models\LogisticQuotes\ShippingLineQuote;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ShippingLineQuoteExport implements FromCollection, WithHeadings, WithMapping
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
        return ShippingLineQuote::getAllWithFilter($this->sortOptions)->get();
    }

    public function headings(): array
    {
        // Заголовки для столбцов в Excel
        return [
            'Shipping Line Code',
            'Shipping Line Name',
            'Email',
            'Phone',
            'Description',

            'Shipping Line Code',
            'Shipping Line Name',
            'Rate Start Date',
            'Rate End Date',
            'Quote Contract Reference',
            'Routing Party',
            'Origin Country',
            'Load Port Code',
            'Load Port Name',
            'Transshipment Port Code',
            'Transshipment Port Name',
            'Destination Port Code',
            'Destination Country',
            'Free Time Port of Loading',
            'Commodity',
            'Container Size',
            'Container Type',
            'Rate Types',
            'Per Container Shipment',
            'Currency',
            'Amount'
        ];
    }

    public function map($model): array
    {
        return [
            $model->shipping_line_code,
            $model->shipping_line_name,
            $model->email,
            $model->phone,
            $model->description,

            $model->rateInformation->shipping_line_code,
            $model->rateInformation->shipping_line_name,
            $model->rateInformation->rate_start_date,
            $model->rateInformation->rate_end_date,
            $model->rateInformation->quote_contract_reference,
            $model->rateInformation->routing_party,
            $model->rateInformation->origin_country,
            $model->rateInformation->load_port_code,
            $model->rateInformation->load_port_name,
            $model->rateInformation->transshipment_port_code,
            $model->rateInformation->transshipment_port_name,
            $model->rateInformation->destination_port_code,
            $model->rateInformation->destination_country,
            $model->rateInformation->free_time_port_of_loading,
            $model->rateInformation->commodity,
            $model->rateInformation->container_size,
            $model->rateInformation->container_type,
            $model->rateInformation->rate_types,
            $model->rateInformation->per_container_shipment,
            $model->rateInformation->currency,
            $model->rateInformation->amount,

            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

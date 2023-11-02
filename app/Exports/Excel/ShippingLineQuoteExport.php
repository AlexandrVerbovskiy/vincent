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
            $model->shippingCompany ? $model->shippingCompany->code : null,
            $model->shippingCompany ? $model->shippingCompany->name : null,
            $model->shippingCompany ? $model->shippingCompany->email : null,
            $model->shippingCompany ? $model->shippingCompany->phone : null,
            $model->shippingCompany ? $model->shippingCompany->description : null,

            $model->rate_start_date,
            $model->rate_end_date,
            $model->quote_contract_reference,
            $model->routing_party,
            $model->origin_country,
            $model->load_port_code,
            $model->load_port_name,
            $model->transshipment_port_code,
            $model->transshipment_port_name,
            $model->destination_port_code,
            $model->destination_country,
            $model->free_time_port_of_loading,
            $model->commodity,
            $model->container_size,
            $model->container_type,
            $model->rate_types,
            $model->per_container_shipment,
            $model->currency,
            $model->amount,

            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

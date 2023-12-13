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
            'Currency',
            'Amount',

            'SEA',
            'Bunker',
            'OTHC',
            'Carrier Security Fee',
            'EMS/SCC',
            'Destination Land Freight',
            'Document Fee',
            'Destination THC',
            'Destination Doc Fee',
            'Equipment Maintenance Fee',
            'Cleaning Charge Destination',
            'Customs Doc Fee Destination',
            'Local Supplementary Charge Dest',
            'Cargo Release Fee',
            'Sealing Charge Destination',
            'Tax Import',
            'Overall Freight Rate',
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
            $model->currency ? $model->currency->code : null,
            $model->amount,

            $model->sea ? $model->sea->value :null,
            $model->bunker ? $model->bunker->value :null,
            $model->othc ? $model->othc->value :null,
            $model->carrierSecurityFee ? $model->carrierSecurityFee->value :null,
            $model->emsScc ? $model->emsScc->value :null,
            $model->destinationLandFreight ? $model->destinationLandFreight->value :null,
            $model->documentFee ? $model->documentFee->value :null,
            $model->destinationThc ? $model->destinationThc->value :null,
            $model->destinationDocFee ? $model->destinationDocFee->value :null,
            $model->equipmentMaintenanceFee ? $model->equipmentMaintenanceFee->value :null,
            $model->cleaningChargeDestination ? $model->cleaningChargeDestination->value :null,
            $model->customsDocFeeDestination ? $model->customsDocFeeDestination->value :null,
            $model->localSupplementaryChargeDest ? $model->localSupplementaryChargeDest->value :null,
            $model->cargoReleaseFee ? $model->cargoReleaseFee->value :null,
            $model->sealingChargeDestination ? $model->sealingChargeDestination->value :null,
            $model->taxImport ? $model->taxImport->value :null,
            $model->overall_freight_rate,

            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

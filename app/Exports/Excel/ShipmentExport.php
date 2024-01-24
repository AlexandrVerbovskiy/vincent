<?php

namespace App\Exports\Excel;

use App\Models\Shipment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ShipmentExport implements FromCollection, WithHeadings, WithMapping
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
        return Shipment::getAllWithFilter($this->sortOptions)->get();
    }

    public function headings(): array
    {
        // Заголовки для столбцов в Excel
        return [
            'BOOKING NUMBER',
            'SHIPPING LINE COMPANY',
            'CONTAINER',
            'CONTAINERS NUMBER',
            'BOOKING STATUS',
            'COMMODITY',
            'ORIGIN PLACE',
            'PORT LOADING',
            'FIRST DISCHARGE PORT',
            'PORT DESTINATION',
            'EMPTY DEPOT',
            'TERMINAL',
            'VESSEL NAME',
            'LLOYDS/IMO NO',
            'VOYAGE NUMBER',

            'SI CUTOFF',
            'VGM CUTOFF',
            'FCL CUTOFF',
            'ESTIMATED DEPARTURE DATE',
            'CARGO CUTOFF',

            'ETA',

            'SHIPPER ID',
            'CONSIGNEE ID',
            'NOTIFY PARTY',
            'CREATED AT',
        ];
    }

    public function map($model): array
    {
        $formattedEta = '';

        foreach ($model->etas as $eta) {
            $formattedEta .= $eta->quantity . $eta->date . "\n";
        }

        return [
            $model->booking_number,
            $model->shippingLineQuote ? $model->shippingLineQuote->shippingCompany->name : null,
            $model->container ? $model->container->name : null,
            $model->containers_number,
            $model->booking_status,
            $model->commodity ? $model->commodity->name : null,
            $model->originPlace ? $model->originPlace->name : null,
            $model->portLoading ? $model->portLoading->name : null,
            $model->firstDischargePort ? $model->firstDischargePort->name : null,
            $model->portDestination ? $model->portDestination->name : null,
            $model->emptyDepot ? $model->emptyDepot->name : null,
            $model->terminal ? $model->terminal->name : null,
            $model->vessel ? $model->vessel->name : null,
            $model->vessel ? $model->vessel->imo : null,
            $model->voyage_number,
            $model->si_cutoff,
            $model->vgm_cutoff,
            $model->fcl_cutoff,
            $model->estimated_departure_date,
            $model->cargo_cutoff,
            rtrim($formattedEta),
            $model->shipper ? $model->shipper->name : null,
            $model->consignee ? $model->consignee->name : null,
            $model->notifyParty ? $model->notifyParty->name : null,
            $model->created_at->format('Y-m-d H:i:s')
        ];
    }

}

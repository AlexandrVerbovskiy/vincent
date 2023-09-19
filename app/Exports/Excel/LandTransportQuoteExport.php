<?php

namespace App\Exports\Excel;

use App\Models\LogisticQuotes\LandTransportQuote;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LandTransportQuoteExport implements FromCollection, WithHeadings, WithMapping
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
        return LandTransportQuote::getAllWithFilter($this->sortOptions)->get();
    }

    public function headings(): array
    {
        // Заголовки для столбцов в Excel
        return [
            'Quote Number',
            'Transport Company',
            'Rate Start Date',
            'Rate End Date',

            'Item Number',
            'Site',
            'Suburb',
            'Equipment',
            'Transport Rate',
            'Wharf Fee',
            'Fuel Surcharge',
            'Energy Surcharge',
            'Booking Fee',
            'Container Chain Fee',
            'Other Fee',
            'Total Rate Before AU GST',
            'Total Rate After AU GST',
            'Other Note'
        ];
    }

    public function map($model): array
    {

        if ($model->item){
            return [
                $model->quote_number,
                $model->transport_company,
                $model->rate_start_date,
                $model->rate_end_date,

                $model->item->item_number,
                $model->item->site,
                $model->item->suburb,
                $model->item->equipment,
                $model->item->transport_rate,
                $model->item->wharf_fee,
                $model->item->fuel_surcharge,
                $model->item->energy_surcharge,
                $model->item->booking_fee,
                $model->item->container_chain_fee,
                $model->item->other_fee,
                $model->item->total_rate_before_au_gst,
                $model->item->total_rate_after_au_gst,

                $model->item->note ? $model->item->note->other_note : '',

                $model->created_at->format('Y-m-d H:i:s')
            ];
        }else{
            return [
                $model->quote_number,
                $model->transport_company,
                $model->rate_start_date,
                $model->rate_end_date,

                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',

                '',

                $model->created_at->format('Y-m-d H:i:s')
            ];
        }
    }

}

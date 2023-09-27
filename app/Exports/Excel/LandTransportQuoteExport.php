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
                $model->id,
                $model->transport_company,
                $model->rate_start_date,
                $model->rate_end_date,

                $model->site,
                $model->suburb,
                $model->equipment,
                $model->transport_rate,
                $model->wharf_fee,
                $model->fuel_surcharge,
                $model->energy_surcharge,
                $model->booking_fee,
                $model->container_chain_fee,
                $model->other_fee,
                $model->total_rate_before_au_gst,
                $model->total_rate_after_au_gst,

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

<?php

namespace App\DTO\LogisticQuotes;

use App\Models\TransportCompany;
use Spatie\DataTransferObject\DataTransferObject;

class LandTransportQuoteDTO extends DataTransferObject
{
    public $note_id;
    public $transport_company_id;
    public $quote_number;
    public $rate_start_date;
    public $rate_end_date;
    public $site;
    public $suburb;
    public $equipment;
    public $transport_rate;
    public $wharf_fee;
    public $fuel_surcharge;
    public $energy_surcharge;
    public $booking_fee;
    public $container_chain_fee;
    public $other_fee;
    public $total_rate_before_au_gst;
    public $total_rate_after_au_gst;
}

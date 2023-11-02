<?php

use App\Http\Requests\LogisticQuotes\LandTransportQuote\StoreRequest;
use App\Http\Requests\LogisticQuotes\LandTransportQuote\UpdateRequest;

class ShippingLineQuoteDTO
{
    public function __construct(StoreRequest|UpdateRequest $request)
    {

    }
}

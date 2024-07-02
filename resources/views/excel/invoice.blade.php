<?php
$proformaInvoice = null;
$commercialInvoice = null;

$invoiceTable = $invoice->getTable();

if ($invoiceTable === 'proforma_invoices') {
    $proformaInvoice = true;
} else {
    $commercialInvoice = true;
}

$balanceDue = 0;
$lessDeposit = 0;
$totalInvoiceValue = 0;

if ($invoice->payment) {
    $totalInvoiceValue = $invoice->invoice_value;
    $lessDeposit = ($invoice->payment->deposit / 100) * $totalInvoiceValue;
    $balanceDue = $totalInvoiceValue - $lessDeposit;
}
?>


    <!DOCTYPE html>
<html lang="ru">
<head>
    <style>
        .invoice-table p {
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
<table class="invoice-table"
       style="border: 1px solid black;border-collapse: collapse; font-size: 9px !important;font-family: Ubuntu, sans-serif;">
    <tbody>
    {{--     header --}}
    <tr>
        <td colspan="5"
            style="text-align: center;font-size: 16px;background-color: #07243c;color: white;border: 1px solid black">
            AUSWASTE RECYCLING
        </td>
        <td colspan="4"
            style="text-align: right;font-size: 15px;font-style: italic;font-weight: bold;border: 1px solid black">{{ $invoiceTitle }}</td>
    </tr>
    <!-- Row 1 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;border-bottom: none;width: 370px;"
            rowspan="2" colspan="5">
            <div><b>EXPORT/BENEFICIARY</b></div>

            @if($invoice->export_beneficiary_raw)
                {!! convertNewlinesToParagraphs($invoice->export_beneficiary_raw) !!}
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;width: 170px;" colspan="2">
            <div><b>EXPORT DECLARATION NUMBER</b></div>
            <p>{{$invoice->export_declaration_number}}</p>
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;width: 170px" colspan="2">
            <div><b>INVOICE Number</b></div>
            <p>{{ $invoice->prefix_invoice_number }}{{$invoice->invoice_number}}{{$invoice->suffix_invoice_number}}</p>
        </td>
    </tr>
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="2">
            <div><b>IMPORT Permit Number</b></div>
            <p>{{ $invoice->import_permit_number }}</p>
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="2">
            <div><b>INVOICE Issue Date</b></div>
            <p>@php echo \Carbon\Carbon::create($invoice->invoice_issue_date)->format('d-M-Y'); @endphp</p>
        </td>
    </tr>
    <tr>
        <td style="border: 1px solid black;border-top: none;vertical-align: bottom;text-align: center;" colspan="5">
            @if($invoice->exportBeneficiary)
                <p><b>TEL / FAX:</b>{{$invoice->exportBeneficiary->phone}}
                    FAX: {{$invoice->exportBeneficiary->fax}}</p>
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="2">
            <div><b>CONTRACT Number</b></div>
            <p>{{ $invoice->contract_number }}</p>
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black">
            <div><b>F/AGENT'S Ref</b></div>
            <p>{{ $invoice->agent_reference }}</p>
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;width: 100px">
            <div><b>SS CO BKG</b></div>
            <p>{{ $invoice->ss_co_bkg }}</p>
        </td>
    </tr>
    <!-- Row 2 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;height: 110px" rowspan="2"
            colspan="5">
            <div><b>CONSIGNEE</b></div>
            @if($invoice->consignee_raw)
                {!! convertNewlinesToParagraphs($invoice->consignee_raw) !!}
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="4">
            <div><b>BUYER</b></div>
            @if($invoice->buyer_raw)
                {!! convertNewlinesToParagraphs($invoice->buyer_raw) !!}
            @endif
        </td>
    </tr>
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="4">
            <div><b>NAME OF SHIPPING LINE</b></div>
            @if($invoice->shippingCompany)
                <p>{{ $invoice->shippingCompany->name }}</p>
            @endif
        </td>
    </tr>
    <!-- Row 3 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" rowspan="3" colspan="5">
            <div><b>NOTIFY PARTY</b></div>
            @if($invoice->notify_party_raw)
                {!! convertNewlinesToParagraphs($invoice->notify_party_raw) !!}
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="2">
            <div><b>Country of ORIGIN</b></div>
            @if($invoice->originCountry)
                <p>{{ strtoupper($invoice->originCountry->name) }}</p>
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="2">
            <div><b>Country of DESTINATION</b></div>
            @if($invoice->destinationCountry)
                <p>{{ strtoupper($invoice->destinationCountry->name) }}</p>
            @endif
        </td>
    </tr>
    <!-- Row 4 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="4">
            <div><b>BILL of LADING/ MAWB</b></div>
            <p>{{ $invoice->bl_mawb_number }}</p>
        </td>
    </tr>
    <!-- Row 5 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;border-bottom: none;" colspan="4">
            <p><b>TERMS OF DELIVERY / PAYMENT</b></p>
        </td>
    </tr>
    <!-- Row 6 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="5">
            <div><b>VESSEL</b></div>
            @if($invoice->vessel)
                <p>{{ $invoice->vessel->name }}</p>
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;border-top: none" rowspan="3"
            colspan="4">
            @if($invoice->payment)
                <p>{{ $invoice->payment->name }}</p><br/>

                {{-- final destination  --}}
                @if($invoice->finalDestination && $invoice->vessel)
                    <p>{{$invoice->vessel->code}} {{ $invoice->finalDestination->port_country_name }}</p>
                @endif
                {{-- country of origin  --}}
                @if($invoice->originCountry)
                    <p>{{ 'COUNTRY OF ORIGIN: ' . strtoupper($invoice->originCountry->name) }}</p>
                @endif
            @endif
        </td>
    </tr>
    <!-- Row 7 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="5">
            <div><b>PORT OF LOADING</b></div>
            @if($invoice->portLoading)
                <p>{{ $invoice->portLoading->port_country_name }}</p>
            @endif
        </td>
    </tr>
    <!-- Row 8 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="5">
            <div><b>PORT OF DISCHARGE</b></div>
            @if($invoice->portDischarge)
                <p>{{ $invoice->portDischarge->port_country_name }}</p>
            @endif
        </td>
    </tr>
    <!-- Row 9 -->
    <tr>
        <td style='vertical-align: top;text-align: left;border: 1px solid black;' colspan="5">
            <div><b>FINAL DESTINATION</b></div>
            @if($invoice->finalDestination)
                <p>{{ $invoice->finalDestination->port_country_name }}</p>
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="4">
            <div><b>INSURED VALUE</b></div>
            <p>USD {{ number_format($invoice->insured_value,2) }}</p>
        </td>
    </tr>
    <!-- Row 10 -->
    <tr>
        <td colspan="3" style="vertical-align: top;text-align: left;border: 1px solid black">
            <div><b>MARKS</b></div>
            <p>{{ $invoice->shipping_mark }}</p>
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black">
            <div><b>PKGS</b></div>
            <p>{{ $invoice->packages }}</p>
        </td>
        <td colspan="5" style="vertical-align: top;text-align: left;border: 1px solid black">
            <div><b>DESCRIPTION OF GOODS</b></div>
            @if($invoice->products)
                <p>{{getUniqueStringByModelFields($invoice->products,'commodity.name',',')}}</p>
            @endif
        </td>
    </tr>
    <!-- Row 11 -->
    <tr>
        <td colspan="3" style="vertical-align: top;text-align: right;border: 1px solid black;border-bottom: none;">
            <div><b>NETT/ GROSS CARGO WT</b></div>
            @if($invoice->products)
                @foreach($invoice->products as $product)
                    <p>{{ number_format($product->quantity, 2) }}</p>
                @endforeach
            @endif
        </td>
        <td rowspan="2" colspan="4" style="vertical-align: top;text-align: left;border: 1px solid black">
            <div><b>(ITEM) Description of Goods</b></div>
            @if($invoice->products)
                @foreach($invoice->products as $product)
                    @if($product->commodity)
                        <p>{{ $product->commodity->name }}</p>
                    @endif
                @endforeach
            @endif

            @if($invoice->payment && $proformaInvoice)
                <p>{{ $invoice->payment->deposit }}%
                    @if($invoice->depositTerm)
                        {{ $invoice->depositTerm->name }}
                    @endif
                </p>
            @endif
        </td>
        <td rowspan="2" style="vertical-align: top;text-align: center;border: 1px solid black">
            <div><b>UNIT PRICE</b></div>
            @if($invoice->products)
                @foreach($invoice->products as $product)
                    {{-- price per 1 item --}}
                    <p>USD {{ number_format($product->unit_price,2) }}</p>
                @endforeach
            @endif
        </td>
        <td rowspan="2" style="vertical-align: top;text-align: center;border: 1px solid black">
            <div><b>TOTAL</b></div>
            @if($invoice->payment)
                @foreach($invoice->products as $product)
                    @php
                        if($proformaInvoice){
                            $invoiceItemValue = ($invoice->payment->deposit / 100 ) * ($product->unit_price * $product->quantity);
                        }else{
                            $invoiceItemValue = $product->unit_price * $product->quantity;
                        }
                    @endphp
                    <p>USD {{ number_format($invoiceItemValue, 2) }}</p>
                @endforeach
            @endif
        </td>
    </tr>
    <!-- Row 12 -->
    <tr>
        <td colspan="3"
            style="vertical-align: bottom;text-align: right;border: 1px solid black;border-right: none;border-top: none">
            <div>TOTAL WEIGHT/MT {{ number_format($invoice->total_weight, 2) }}</div>
            @if($invoice->unit_measure)
                <p>{{ $invoice->unit_measure->name }}</p>
            @endif
        </td>
    </tr>
    <!-- Row 13 -->
    <tr>
        <td style="vertical-align: top;text-align: right;border: 1px solid black;" colspan="8">
            <p><b>+ GST {{$invoice->gst}}%</b></p>
            @if($invoice->payment && $invoice->payment->payment_type === 'TT')
                <p><b>INVOICE VALUE:</b></p>
                @if($commercialInvoice)
                    <p><b>LESS: DEPOSIT</b></p>
                @else
                    <p><b>TO PAY: DEPOSIT</b></p>
                @endif
                <p><b>BALANCE DUE:</b></p>
            @else
                <p><b>INVOICE VALUE:</b></p>
            @endif
        </td>
        <td style="vertical-align: top;text-align: center;border: 1px solid black">
            <p>
                @if($invoice->buyer->country && $invoice->buyer->country->name === 'Australia')
                    <b>USD {{ number_format($lessDeposit,2)  }}</b>
                @else
                    <b>N/A</b>
                @endif
            </p>

            @if($invoice->payment)
                @if($invoice->payment->payment_type === 'TT')
                    {{-- invoice value --}}
                    <p><b>USD {{ number_format($totalInvoiceValue, 2) }}</b></p>
                    {{-- less deposit \ to pay deposit --}}
                    <p><b>USD {{ number_format($lessDeposit,2) }}</b></p>
                    {{-- balance due --}}
                    <p><b>USD {{ number_format($balanceDue, 2) }}</b></p>
                @else
                    {{-- invoice value --}}
                    <p><b>USD {{ number_format($totalInvoiceValue, 2) }}</b></p>
                @endif
            @endif
        </td>
    </tr>
    <!-- Row 14 -->
    <tr>
        <td style="border: 1px solid black;" colspan="7"></td>
        <td style="text-align: center;background-color: #07243c;color: white;border: 1px solid black;">ETA</td>
        <td style="border: 1px solid black;text-align: center">
            <b> @php if($invoice->eta){ echo \Illuminate\Support\Carbon::create($invoice->eta)->format('j-M-Y');} @endphp</b>
        </td>
    </tr>
    <!-- Row 15 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="9">
            <div><b>ADDITIONAL INFORMATION</b></div>
            @if($invoice->bank)
                <p> Bank details for payments</p>
                <p>{{ $invoice->bank->bank_name }}</p>
                <p>ADDRESS: {{ $invoice->bank->address }}</p>
                <p>AC NAME: {{ $invoice->bank->title }}</p>
                <p>USD A/C NO.: {{ $invoice->bank->account_number }}</p>
                <p>SWIFT CODE: {{ $invoice->bank->swift_code }}</p>
            @endif

            <p>Please ensure the Exporter Invoice Number is included in Reference field</p>
            <p>Payment advice emails should be sent to Accounts@Auswaste.com.au</p>
        </td>
    </tr>
    </tbody>
</table>
</body>
</html>

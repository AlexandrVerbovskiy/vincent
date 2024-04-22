<!DOCTYPE html>
<html lang="ru">
<head>
    <style>
        html, body {
            font-size: 9px !important;
            font-family: Ubuntu, sans-serif;
        }
    </style>
</head>
<body>
<table style="border: 1px solid black;border-collapse: collapse;">
    <tbody>
    {{--     header --}}
    <tr>
        <td colspan="5"
            style="text-align: center;font-size: 16px;background-color: #0b69c6;color: white;border: 1px solid black">
            AUSWASTE RECYCLING
        </td>
        <td colspan="4"
            style="text-align: right;font-size: 15px;font-style: italic;font-weight: bold;font-family: Ubuntu;border: 1px solid black">{{ $invoiceTitle }}</td>
    </tr>
    <!-- Row 1 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;border-bottom: none;width: 370px;"
            rowspan="2" colspan="5">
            <div><b>EXPORT/BENEFICIARY</b></div>
            <br><br>
            @if($invoice->exportBeneficiary)
                <div>{{$invoice->exportBeneficiary->name}}</div><br>
                <div>{{ implode(', ', $invoice->exportBeneficiary->streets->pluck('name')->map(function ($name) { return trim($name); })->toArray()) }}</div>
                {{--                    <div>ABN: 18 102 521 460</div><br>--}}
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;width: 170px;" colspan="2">
            <div><b>EXPORT DECLARATION NUMBER</b></div>
            <br><br>
            <div>{{$invoice->export_declaration_number}}</div>
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;width: 170px" colspan="2">
            <div><b>INVOICE Number</b></div>
            <br><br>
            <div>{{ $invoice->prefix_invoice_number }}{{$invoice->invoice_number}}{{$invoice->suffix_invoice_number}}</div>
        </td>
    </tr>
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="2">
            <div><b>IMPORT Permit Number</b></div>
            <br><br>
            <div>{{ $invoice->import_permit_number }}</div>
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="2">
            <div><b>INVOICE Issue Date</b></div>
            <br><br>
            <div>@php echo \Carbon\Carbon::create($invoice->invoice_issue_date)->format('d-M-Y'); @endphp</div>
        </td>
    </tr>
    <tr>
        <td style="border: 1px solid black;border-top: none;vertical-align: bottom;text-align: center;" colspan="5">
            @if($invoice->exportBeneficiary)
                <div><b>TEL / FAX:</b>{{$invoice->exportBeneficiary->phone}}
                    FAX: {{$invoice->exportBeneficiary->fax}}</div>
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="2">
            <div><b>CONTRACT Number</b></div>
            <br><br>
            <div>{{ $invoice->contract_number }}</div>
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black">
            <div><b>F/AGENT'S Ref</b></div>
            <br><br>
            <div>{{ $invoice->agent_reference }}</div>
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;width: 100px">
            <div><b>SS CO BKG</b></div>
            <br><br>
            <div>{{ $invoice->ss_co_bkg }}</div>
        </td>
    </tr>
    <!-- Row 2 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;height: 110px" rowspan="2"
            colspan="5">
            <div><b>CONSIGNEE</b></div>
            <br><br>
            @if($invoice->consignee)
                <div>{{$invoice->consignee->name}}</div><br>
                <div>{{ implode(', ', $invoice->consignee->streets->pluck('name')->map(function ($name) { return trim($name); })->toArray()) }}</div>
                <br>
                <div>E MAIL : {{$invoice->consignee->email}}</div>
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="4">
            <div><b>BUYER</b></div>
            <br><br>
            @if($invoice->buyer)
                <div>{{$invoice->buyer->name}}</div>
            @endif
        </td>
    </tr>
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="4">
            <div><b>NAME OF SHIPPING LINE</b></div>
            <br><br>
            @if($invoice->shippingCompany)
                <div>{{ $invoice->shippingCompany->name }}</div>
            @endif
        </td>
    </tr>
    <!-- Row 3 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" rowspan="3" colspan="5">
            <div><b>NOTIFY PARTY</b></div>
            <br><br>
            @if($invoice->notifyParty)
                <div>{{$invoice->notifyParty->name}}</div><br>
                <div>{{ implode(', ', $invoice->notifyParty->streets->pluck('name')->map(function ($name) { return trim($name); })->toArray()) }}</div>
                <br>
                <div>E MAIL : {{$invoice->notifyParty->email}}</div>
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="2">
            <div><b>Country of ORIGIN</b></div>
            <br><br>
            @if($invoice->originCountry)
                <div>@php echo strtoupper($invoice->originCountry->name) @endphp</div>
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="2">
            <div><b>Country of DESTINATION</b></div>
            <br><br>
            @if($invoice->destinationCountry)
                <div>@php echo strtoupper($invoice->destinationCountry->name) @endphp</div>
            @endif
        </td>
    </tr>
    <!-- Row 4 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="4">
            <div><b>BILL of LADING/ MAWB</b></div>
            <br><br>
            <div>{{ $invoice->bl_mawb_number }}</div>
        </td>
    </tr>
    <!-- Row 5 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;border-bottom: none;" colspan="4">
            <div><b>TERMS OF DELIVERY / PAYMENT</b></div><br>
        </td>
    </tr>
    <!-- Row 6 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="5">
            <div><b>VESSEL</b></div>
            <br><br>
            @if($invoice->vessel)
                <div>{{ $invoice->vessel->name }}</div>
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;border-top: none" rowspan="3"
            colspan="4">
            {{ $invoice->terms_delivery_payment }}
        </td>
    </tr>
    <!-- Row 7 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="5">
            <div><b>PORT OF LOADING</b></div>
            <br><br>
            @if($invoice->portLoading)
                <div>{{ $invoice->portLoading->port_country_name }}</div>
            @endif
        </td>
    </tr>
    <!-- Row 8 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black;" colspan="5">
            <div><b>PORT OF DISCHARGE</b></div>
            <br><br>
            @if($invoice->portDischarge)
                <div>{{ $invoice->portDischarge->port_country_name }}</div>
            @endif
        </td>
    </tr>
    <!-- Row 9 -->
    <tr>
        <td style='vertical-align: top;text-align: left;border: 1px solid black;' colspan="5">
            <div><b>FINAL DESTINATION</b></div>
            <br><br>
            @if($invoice->finalDestination)
                <div>{{ $invoice->finalDestination->port_country_name }}</div>
            @endif
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="4">
            <div><b>INSURED VALUE</b></div>
            <br><br>
            <div>{{ $invoice->insured_value }}</div>
        </td>
    </tr>
    <!-- Row 10 -->
    <tr>
        <td colspan="3" style="vertical-align: top;text-align: left;border: 1px solid black;width: 100px" >
            <div><b>MARKS</b></div>
            <br><br>
            <div>{{ $invoice->shipping_mark }}</div>
        </td>
        <td style="vertical-align: top;text-align: left;border: 1px solid black">
            <div><b>PKGS</b></div>
            <br><br>
            <div>{{ $invoice->packages }}</div>
        </td>
        <td colspan="5" style="vertical-align: top;text-align: left;border: 1px solid black" >
            <div><b>DESCRIPTION OF GOODS</b></div>
            <br><br>
            @if($invoice->commodity)
                <div>{{ $invoice->commodity->name }}</div>
            @endif
        </td>
    </tr>
    <!-- Row 11 -->
    <tr>
        <td colspan="3" style="vertical-align: top;text-align: right;border: 1px solid black;border-bottom: none;">
            <div><b>NETT/ GROSS CARGO WT</b></div>
            <br><br>
            <div>{{ number_format($invoice->total_weight, 2) }}</div>
        </td>
        <td rowspan="2" colspan="4" style="vertical-align: top;text-align: left;border: 1px solid black;height: 120px"  >
            <div><b>(ITEM) Description of Goods</b></div>
            <br><br>
            @if($invoice->commodity)
                <div>{{ $invoice->commodity->name }}</div><br>
            @endif

            @if($invoice->payment)
                <div>{{ $invoice->payment->deposit }}% @if($invoice->depositTerm){{ $invoice->depositTerm->name }} @endif</div><br>
            @endif
        </td>
        <td rowspan="2" style="vertical-align: top;text-align: center;border: 1px solid black">
            <div><b>UNIT PRICE</b></div>
            <br><br>
            <div>USD {{ number_format($invoice->unit_price, 2) }}</div>
        </td>
        <td rowspan="2" style="vertical-align: top;text-align: center;border: 1px solid black">
            <div><b>TOTAL</b></div>
            <br><br>
            @if($invoice->payment)
                @php $totalDepositValue =  ($invoice->payment->deposit / 100 ) * ($invoice->unit_price * $invoice->total_weight)@endphp
                <div>USD {{ number_format($totalDepositValue, 2) }}</div>
            @endif
        </td>
    </tr>
    <!-- Row 12 -->
    <tr>
        <td colspan="3"
            style="vertical-align: bottom;text-align: right;border: 1px solid black;border-right: none;border-top: none">
            <div>TOTAL WEIGHT/MT {{ number_format($invoice->total_weight, 2) }}</div><br>
            @if($invoice->unit_measure)
                <div>{{ $invoice->unit_measure->name }}</div>
            @endif
        </td>
    </tr>
    <!-- Row 13 -->
    <tr>
        <td style="vertical-align: top;text-align: right;border: 1px solid black;" colspan="8">
            <div><b>+ GST {{$invoice->gst}}%</b></div>
            <br><br>
            <div><b>INVOICE VALUE</b></div>
        </td>
        <td style="vertical-align: top;text-align: center;border: 1px solid black">
            <div><b>N/A</b></div>
            <br><br>
            @if($invoice->payment)
                <div><b>USD {{ number_format($totalDepositValue, 2) }}</b></div>
            @endif
        </td>
    </tr>
    <!-- Row 14 -->
    <tr>
        <td style="border: 1px solid black;" colspan="7"></td>
        <td style="text-align: center;background-color: #0b69c6;border: 1px solid black;">ETA</td>
        <td style="border: 1px solid black;"></td>
    </tr>
    <!-- Row 15 -->
    <tr>
        <td style="vertical-align: top;text-align: left;border: 1px solid black" colspan="9">
            <div><b>ADDITIONAL INFORMATION</b></div>
            <br><br>
            @if($invoice->bank)
                <div> Bank details for payments</div>
                <br>
                <div>{{ $invoice->bank->bank_name }}</div>
                <br>
                <div>ADDRESS: {{ $invoice->bank->address }}</div>
                <br>
                <div>AC NAME: {{ $invoice->bank->title }}</div>
                <br>
                <div>USD A/C NO.: {{ $invoice->bank->account_number }}</div>
                <br>
                <div>SWIFT CODE: {{ $invoice->bank->swift_code }}</div>
                <br>
            @endif

            <div>Please ensure the Exporter Invoice Number is included in Reference field</div>
            <br>
            <div>Payment advice emails should be sent to Accounts@Auswaste.com.au</div>
        </td>
    </tr>
    </tbody>
</table>
</body>
</html>

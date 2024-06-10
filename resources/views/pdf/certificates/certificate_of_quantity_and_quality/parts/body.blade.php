{{-- content --}}
<div style="font-weight: bold">{!! $certificate->content !!}</div>

<div>
    <br/>
    <p><b>TOTAL QUANTITY FOR THIS SHIPMENT:</b> {{ $model->total_weight }} {{ $model->unitMeasure->name }} </p>
{{--    <p><b>SPECIFICATIONS:</b> NO WAX, NO WET AS PER CEPI, GRADE PURE OCC 95/5 EX AUSTRALIA AS SAMPLES APPROVAL</p>--}}
{{--    <p><b>MOISTURE:</b> 12PCT MAX</p>--}}
{{--    <p><b>PROHIBITIVE MATERIALS:</b>  1PCT MAX</p>--}}
    <br/>
    <table style="margin: 0;">
        <tr>
            <td><b>COMMODITY:</b></td>
            @foreach($model->products as $product)
                <td>{{ $product->commodity->name }} ({{ $product->typeOfCommodity->name }})</td>
            @endforeach
        </tr>
        <tr>
            <td><b>HS CODE:</b></td>
            @foreach($model->products as $product)
                @if($product->commodity->hs_code)
                    <td>{{ $product->commodity->hs_code }}</td>
                @else
                    <td>-</td>
                @endif
            @endforeach
        </tr>
        <tr>
            <td><b>UNIT PRICE:</b></td>
            @foreach($model->products as $product)
                <td>USD {{ $product->unit_price }} PER {{ $model->unitMeasure->name }}</td>
            @endforeach
        </tr>
    </table>
    <br/>
    <p><b>COUNTRY OF ORIGIN:</b> {{ strtoupper($model->originCountry->name) }}</p>
    <p><b>PACKING:</b> {{ strtoupper($model->packing->name) }}</p>
    <br/>
    <p><b>{{$model->incoterm->code}} {{ $model->portDischarge->port_country_name }}, INCLUDED DTHC AND CIC,LSS</b></p>
    <br/>
    <p><b>TRADE TERM:</b> INCOTERM 2020</p>
    <p><b>OTHER TERMS AND CONDITIONS AS PER CONTRACT NO:</b> xxx  DATED xxx</p>
    <p><b>L/C NUMBER:</b> XXX DATE: xxx</p>
    <br/>
</div>


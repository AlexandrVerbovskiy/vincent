{{-- content --}}
<div style="font-weight: bold">{!! $certificate->content !!}</div>

<div>
    <br/>
    <p><b>TOTAL QUANTITY FOR THIS SHIPMENT:</b> {{ $model->total_weight }} {{ $model->unitMeasure->name }} </p>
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
    @if(count($letterCredit) && array_key_exists('QUALITY',$letterCredit))
        <p><b>SPECIFICATIONS:</b></p>
        @foreach($letterCredit['QUALITY'] as $key => $value)
            @if($value)
                <p><b>{{ $key }} </b>{{$value}}</p>
            @else
                <p><b>{{$key}} </b></p>
            @endif
        @endforeach
    @endif
    <br/>
    <p><b>COUNTRY OF ORIGIN:</b> {{ strtoupper($model->originCountry->name) }}</p>
    <p><b>PACKING:</b> {{ $model->packing ? strtoupper($model->packing->name) : null}}</p>
    <br/>
    <p><b>{{$model->incoterm ? $model->incoterm->code : null  }} {{ $model->portDischarge ? $model->portDischarge->port_country_name : null }}, INCLUDED DTHC AND CIC,LSS</b></p>
    <br/>
    <p><b>TRADE TERM:</b> {{ $letterCredit['INCOTERMS'] }}</p>
    {{--    <p><b>OTHER TERMS AND CONDITIONS AS PER CONTRACT NO:</b> xxx  DATED xxx</p>--}}
    <p><b>L/C NUMBER:</b> {{ $letterCredit['LC_NO'] }} DATE: {{ $letterCredit['DATE'] }}</p>
    <br/>
</div>


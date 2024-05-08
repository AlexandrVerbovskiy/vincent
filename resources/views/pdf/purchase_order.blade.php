<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        @font-face {
            font-family: 'NotoSerifHK-ExtraLight';
            font-weight: normal;
            src: url({{ storage_path('fonts/Noto/NotoSerifHK-ExtraLight.ttf') }}) format('truetype');
        }

        @font-face {
            font-family: 'NotoSerifHK-ExtraLight';
            font-weight: bold;
            src: url({{ storage_path('fonts/Noto/NotoSerifHK-Bold.ttf') }}) format('truetype');
        }

        body {
            font-family: 'NotoSerifHK-ExtraLight', sans-serif;
        }

        .bold {
            font-weight: bold;
        }
    </style>

</head>

<body>

{{-- header --}}
<div>
    @if($heading)
        {!! $heading !!}
    @else
        <div class="bold" style="display: block;text-align: center;">
            <div style="font-size: 30px">AUSWASTE RECYCLING PTY. LTD.</div>
            <div>ABN: 18 102 521 460</div>
            <div>Suite 1, 88 McCullough Street, Sunnybank, Queensland 4109, AUSTRALIA</div>

            <div style="display: block;text-align: right;margin-top: 25px">
                <div>P: 61 7 3345 1288</div>
                <div>F: 61 7 3344 1288</div>
                <div>operation@auswaste.com.au</div>
            </div>
        </div>
    @endif

    <hr>

    <div style="display: block;text-align: right;">
        <div class="bold" style="display: block;text-align: center;margin-top: 15px">
            <div>{{$purchaseOrderTitle}}</div>
        </div>

        <div class="bold" style="margin-top: 10px">
            <div>CONTRACT NO.: {{ $poNumber }}</div>
            <div>DATE: {{ $date }}</div>
        </div>
    </div>
</div>

{{-- buyer - seller --}}
<div style="margin-top: 35px;">
    <div style="display: table;width: 100%">
        <div style="display: table-cell;width: 40%;text-align: center;">
            <div><b>Buyer 买方:</b></div>
            <div>
                @if($buyer)
                    <div>{{ $buyer->name }}</div>

                    <div>
                        {{ implode(', ', $buyer->streets->pluck('name')->map(function ($name) { return trim($name); })->toArray()) }}
                    </div>
                @endif
            </div>
        </div>

        <div style="display: table-cell;width: 40%;text-align: center">
            <div><b>Seller 卖方:</b></div>
            <div>
                @if($seller)
                    <div>{{ $seller->name }}</div>

                    <div>
                        {{ implode(', ', $seller->streets->pluck('name')->map(function ($name) { return trim($name); })->toArray()) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{--  content  --}}
<div style="margin-top: 45px">
    <div>
        We, <b>{{ $buyer->name }}</b>, confirm that we are ready, willing and able to buy
        @foreach($products as $key => $product)
            {{$product->typeOfCommodity->name}}@if ($key !== count($products) - 1),@endif
        @endforeach
        from
        <b>{{ $seller->name }}</b> under the following terms and conditions:
    </div>

    <div style="margin-top: 15px">
        <table style="width: 100%; border-collapse: collapse; border: 1px solid black;">
            <tr>
                <td style="text-align: left; width: 30%; border: 1px solid black;"><b>• Commodity 商品名称 :</b></td>
                @foreach($products as $product)
                    <td style="text-align: left; border: 1px solid black;padding-left: 5px;padding-right: 5px">{{ $product->commodity->name }}</td>
                @endforeach
            </tr>
            <tr>
                <td style="text-align: left; width: 30%; border: 1px solid black;"><b>• Quantity 数量 :</b></td>
                @foreach($products as $product)
                    <td style="text-align: left; border: 1px solid black;padding-left: 5px;padding-right: 5px">{{ $product->quantity }} {{ $unitMeasure }} +/- {{ $quantityTolerance }}%</td>
                @endforeach
            </tr>
            <tr>
                <td style="text-align: left; width: 30%; border: 1px solid black;"><b>• Unit price 单价 :</b></td>
                @foreach($products as $product)
                    <td style="text-align: left; border: 1px solid black;padding-left: 5px;padding-right: 5px">{{ $currency }} {{ $product->unit_price }}/{{ $unitMeasure }}; {{ $incoterm }} - {{ $portLoading }}, {{ $portLoadingCountry }}</td>
                @endforeach
            </tr>
        </table>

{{--        <div><b>• Commodity 商品名称:</b> {{ $commodity }}</div>--}}
{{--        <div><b>• Quantity 数量:</b> {{ $quantity }} {{ $unitMeasure }}</div>--}}
{{--        <div><b>• Unit price and value 单价和价值:</b> {{ $currency }} {{ $unitPrice }}/{{$unitMeasure}} {{ $incoterm }}--}}
{{--            - {{ $portLoading }} , {{ $portLoadingCountry }}</div>--}}

        <div><b>• Origin 起源地:</b> {{ $origin }}</div>
        <div><b>• Packing 包装:</b> {{ $packing }}</div>
        <div><b>• Payment 付款条款:</b> {{ $payment }}</div>

        @if(count($deposits))
            <div><b>• Payment terms 支付条件:</b>
                <@foreach($deposits as $index => $deposit)
                    @if ($index === 0)
                        <div style="margin-left: 45px">
                            deposit: {{$deposit}}% {{ $currency }}
                            {{ number_format((round($contractValue * $deposit) / 100), 2, '.', ',') }}
                            {{ isset($paymentTerms[$index]) ? $paymentTerms[$index]->name : null }}
                        </div>
                    @elseif($deposit > 0 && $index < count($deposits) - 1)
                        <div style="margin-left: 45px">
                            other: {{$deposit}}% {{ $currency }}
                            {{ (round($contractValue * $deposit) / 100) }}
                            {{ isset($paymentTerms[$index]) ? $paymentTerms[$index]->name : null }}
                        </div>
                    @else
                        @if(isset($paymentTerms[$index]))
                            <div style="margin-left: 45px">
                                balance: {{ $paymentTerms[$index]->name }}
                            </div>
                        @endif
                    @endif
                @endforeach
            </div>
        @endif

        <div><b>• Port of Loading 起运港:</b> {{ $portLoading }}, {{ $portLoadingCountry }}</div>

        @if($latestShipment)
            <div><b>• Latest date of shipment 最晚装运日期:</b> {{ $latestShipment }}</div>
        @endif

        @if($etas)
            <div><b>• ETA 预计到达时间:</b>
                @foreach($etas as $eta)
                    <div style="margin-left: 45px">
                        {{ $eta['quantity'] }}{{ $unitMeasure }} ETA
                        BEFORE {{ \Carbon\Carbon::parse($eta['date'])->format('jS F Y') }}
                    </div>
                @endforeach
            </div>
        @endif
        <div><b>• Loading 装柜要求:</b> {{ $loadingPrefix }} {{ $loading }} {{ $unitMeasure }} per {{ $loadingSuffix }}
        </div>
    </div>
</div>

{{--  other terms  --}}
@if(count($contractTerms) || $otherTerms)
    <div style="margin-top: 35px"><b>Other Terms:</b></div>

    @if($otherTerms)
        <div style="margin-top: 15px">
            @foreach($otherTerms as $otherTerm)
                <div>• {{ $otherTerm['title'] }}</div>
            @endforeach
        </div>
    @endif

    @if(count($contractTerms))
        <div style="margin-top: 15px">
            @foreach($contractTerms as $contractTerm)
                <div style="margin-top: 7px">• {{ $contractTerm->term }}</div>
            @endforeach
        </div>
    @endif
@endif

{{-- footer --}}
<div style="margin-top: 35px">
    <table style="width: 100%">
        <tr style="width: 50%; text-align: center">
            <td><b>THE BUYER</b></td>
            <td><b>THE SELLER</b></td>
        </tr>

        <tr style="width: 50%; text-align: center">
            @if($buyer)
                <td style="padding-top: 95px;">{{ $buyer->name }}</td>
            @endif

            @if($seller)
                <td style="padding-top: 95px;">{{ $seller->name }}</td>
            @endif
        </tr>
    </table>

    <div style="margin-top: 40px;font-weight: bold">
        Please sign with stamp and return one copy of this contract to operation@auswaste.com.au
    </div>
</div>

@if($additionalConditions)
    {{-- ADDITIONAL CONDITIONS --}}
    <div style="page-break-before: always;padding:35px">

        <div>
            Refer Contract No: {{ $poNumber }}
        </div>

        <div style="font-weight: bold; text-decoration: underline; margin-top: 20px">
            ADDITIONAL CONDITIONS - The below conditions are integral part of this contract
        </div>

        <div style="margin-top: 20px">
            1. This contract is final agreement between us and will supersede all previous communications
            and correspondence related to this contract.
        </div>

        <div style="margin-top: 20px">
            2. In case of force majeure (strike, lockout, riot, war, explosion, civil disturbances, military act,
            terrorist act, interruption to or lack of transportation, government regulations, action of a
            court, act of God or pandemic), we shall be released from all our obligations to perform under
            this contract.
        </div>

        <div style="margin-top: 20px">
            3. Ownership of goods remains with seller until goods are paid for in full or bills of exchange
            honored.
        </div>

        <div style="margin-top: 20px">
            4. We will send the material and quality issues within 14 days from date of receipt of the
            material after the required checking and testing if any contamination such as PP/PS/PET/PA or
            etc founded will be claim from the seller. In case of any quality issue, we will provide the quality
            issue along with the picture and samples via email.
        </div>

        <div style="margin-top: 20px">
            5. This contract is subject to our general conditions of supplies sent separately by post/mail. By
            accepting this contract, the buyer has explicitly confirms having received and seen the general
            conditions of purchases. These general conditions form an integral part of the agreement.
        </div>

        <hr style="margin-top: 20px">

        <div style="margin-top: 20px">
            By signing of this contract, both parties below are fully accepted the term and conditions as
            above.
        </div>

        <div style="font-weight: bold;margin-top: 40px;">
            Thanks & best regards,
        </div>

        <table style="width: 100%;margin-top: 55px">
            <tr style="width: 50%; text-align: center">
                <td>THE BUYER</td>
                <td>THE SELLER</td>
            </tr>

            <tr style="width: 50%; text-align: center;">
                @if($buyer)
                    <td style="padding-top: 95px;">{{ $buyer->name }}</td>
                @endif

                @if($seller)
                    <td style="padding-top:95px;">{{ $seller->name }}</td>
                @endif
            </tr>
        </table>
    </div>
@endif

</body>

</html>

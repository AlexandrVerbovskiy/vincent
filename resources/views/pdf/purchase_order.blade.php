<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        @font-face {
            font-family: 'NotoSerifHK-ExtraLight';
            font-weight: normal;
            font-style: normal;
            font-variant: normal;
            src: url("storage/fonts/NotoSerifHK-ExtraLight.ttf") format('truetype');
        }

        body {
            font-family: 'NotoSerifHK-ExtraLight', sans-serif;
        }

    </style>

</head>

<body>

{{-- header --}}
<div>
    <div style="display: block;text-align: center;font-weight: bold;">
        <div style="font-size: 30px">AUSWASTE RECYCLING PTY. LTD.</div>
        <div>ABN: 18 102 521 460</div>
        <div>Suite 1, 88 McCullough Street, Sunnybank, Queensland 4109, AUSTRALIA</div>
    </div>

    <div style="display: block;text-align: right;">
        <div style="font-weight: bold;margin-top: 25px">
            <div>P: 61 7 3345 1288</div>
            <div>F: 61 7 3344 1288</div>
            <div>operation@auswaste.com.au</div>
        </div>

        <hr>

        <div style="display: block;text-align: center;font-weight: bold;margin-top: 15px">
            <div>CONTRACT</div>
        </div>

        <div style="font-weight: bold;margin-top: 10px">
            <div>CONTRACT NO.: {{ $poNumber }}</div>
            <div>DATE: {{ $date }}</div>
        </div>
    </div>
</div>

{{-- buyer - seller --}}
<div style="margin-top: 35px;">
    <div style="display: table;width: 100%">
        <div style="display: table-cell;width: 50%;text-align: center;">
            <div>Buyer 买方:</div>
            <div>
                @if($buyer)
                    <div>{{ $buyer->name }}</div>
                    @foreach($buyer->streets as $street)
                        <div>{{ $street->name }}, {{$buyer->city->name}}</div>
                    @endforeach
                    <div>{{ $buyer->country->name }}</div>

                @endif
            </div>
        </div>

        <div style="display: table-cell;width: 50%;text-align: center">
            <div>Seller 卖方:</div>
            <div>
                @if($seller)
                    <div>{{ $seller->name }}</div>
                    @foreach($seller->streets as $street)
                        <div>{{ $street->name }}</div>
                    @endforeach
                    <div>{{ $seller->country->name }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

{{--  content  --}}
<div style="margin-top: 45px">
    <div>
        We, {{ $buyer->name }}, confirm that we are ready, willing and able to buy {{ $commodity }} from
        {{ $seller->name }} PhD under the following terms and conditions:
    </div>

    <div style="margin-top: 15px">
        <div>• Commodity 商品名称: {{ $commodity }}</div>
        <div>• Quantity 数量: {{ $quantity }} {{ $unitMeasure }}</div>
        <div>• Origin 起源地: {{ $origin }}</div>
        <div>• Unit price and value 单价和价值: {{ $currency }} {{ $unitPrice }}/{{$unitMeasure}} {{ $incoterm }}</div>
        <div>• Packing 包装: {{ $packing }}</div>
        <div>• Payment 付款条款: {{ $payment }}</div>
        <div>• Payment terms :
            <@foreach($deposits as $index => $deposit)
                @if ($index === 0)
                    <div style="margin-left: 45px">
                        deposit: {{$deposit}}% {{ $currency }}
                        {{ round($contractValue / $deposit) }}
                        {{ $paymentTerms ? $paymentTerms[$index]->name : null }}
                    </div>
                @elseif($deposit > 0 && $index < count($deposits) - 1)
                    <div style="margin-left: 45px">
                        other: {{$deposit}}% {{ $currency }}
                        {{ round($contractValue / $deposit) }}
                        {{ $paymentTerms ? $paymentTerms[$index]->name : null }}
                    </div>
                @else
                    <div style="margin-left: 45px">
                        balance: {{ $paymentTerms ? $paymentTerms[$index]->name : null }}
                    </div>
                @endif

            @endforeach
        </div>
        <div>• Port of Loading 起运港: {{ $portLoading }}, {{ $portLoadingCountry }}</div>
        <div>• Latest date of shipment 最晚装运日期: {{ $latestShipment }}</div>
        <div>• Loading 装柜要求: {{ $loadingPrefix }} {{ $loading }} {{ $unitMeasure }} per {{ $loadingSuffix }}</div>
    </div>
</div>

{{--  other terms  --}}
@if($contractTerms)
    <div style="margin-top: 35px">
        <div>Other Terms:</div>
        <div style="margin-top: 10px">• Shipment details: Shipment details will be provide soon.</div>
        @foreach($contractTerms as $contractTerm)
            <div style="margin-top: 7px">• {{ $contractTerm->term }}</div>
        @endforeach
    </div>
@endif

{{-- footer --}}
<div style="margin-top: 35px">
    <table style="width: 100%">
        <tr style="width: 50%; text-align: center">
            <td>THE BUYER</td>
            <td>THE SELLER</td>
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
                    <td  style="padding-top:95px;">{{ $seller->name }}</td>
                @endif
            </tr>
        </table>
    </div>
@endif

</body>

</html>

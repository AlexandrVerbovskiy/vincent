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
            margin: 5px 55px;
        }

        .title-order {
            color: gray;
            font-size: 27px;
            margin-top: 20px;
        }

        .font-normal-order {
            font-weight: 400;
            font-size: 14px;
        }

        .border-order {
            width: 100%;
            height: 2px;
            background-color: #000;
            margin-top: 15px;
        }

        .container-order {
            display: table;
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            border-spacing: 20px 0;
            border-collapse: separate;
            margin-top: 30px;
        }

        .buyer,
        .seller {
            display: table-cell;
            width: 50%;
            vertical-align: top;
            box-sizing: border-box;
            padding: 10px;
            border: 1px solid gray;
        }

        .buyer p,
        .seller p {
            margin: 0;
            line-height: 1.2;
        }

        .text-header-order {
            width: 40%;
            display: inline-block;
            font-weight: 600;
        }
    </style>
</head>

<body>

    {{-- header --}}
    <div>
        <div style="display: block;text-align: center;">
            <div class="title-order">AUSWASTE RECYCLING PTY. LTD.</div>
            <div class="font-normal-order">ABN: 18 102 521 460</div>
            <div class="font-normal-order">Suite 1, 88 McCullough Street, Sunnybank, Queensland 4109, AUSTRALIA</div>
        </div>

        <div style="display: block;text-align: right; font-size: 13px;">
            <div style="margin-top: 25px">
                <div>P: 61 7 3345 1288</div>
                <div>F: 61 7 3344 1288</div>
                <div>operation@auswaste.com.au</div>
            </div>
        </div>
        <div class="border-order"></div>
        <div style="font-weight: bold; margin-top: 7px; text-align: center;">
            CONTRACT
        </div>
        <div style="font-weight: bold;
    margin-top: 10px;
    text-align: right;
    margin-right: 20px;
    font-size: 12px;">
            <div>CONTRACT NO.: {{ $poNumber }}</div>
            <div>DATE: {{ $date }}</div>
        </div>
    </div>

    {{-- buyer - seller --}}
    <div class="container-order">
        <div class="buyer">
            @if($buyer)
                <strong>Buyer</strong>
                <p>{{ $buyer->name }}</p>
                @foreach($buyer->streets as $street)
                    <p>{{ $street->name }} , {{$buyer->city->name}}</p>
                @endforeach
                <p>{{ $buyer->country->name }}</p>
            @endif
        </div>

        <div class="seller">
            @if($seller)
                <strong>Seller</strong>
                <p>{{ $seller->name }}</p>
                @foreach($seller->streets as $street)
                    <p>{{ $seller->name }}</p>
                @endforeach
                <p>{{ $seller->country->name }}</p>

            @endif
        </div>
    </div>

    {{--  content  --}}
    <div style="margin-top: 45px">
        <div>
            We, <srtong>Tessie Schumm</srtong>, confirm that we are ready, willing and able to sell
            commodity_temporibus_230 to
            Mr. Tatum Schowalter PhD under the following terms and conditions:
        </div>

        <div style="margin-top: 15px">
            <div><div class="text-header-order">• Commodity 商品名称:</div> <span>{{ $commodity }}</span></div>
            <div><div class="text-header-order">• Quantity 数量:</div> <span>{{ $quantity }} {{ $unitMeasure }}</span></div>
            <div><div class="text-header-order">• Origin 起源地:</div> <span>{{ $origin }}</span></div>
            <div><div class="text-header-order">• Unit price and value 单价和价值</div>: <span>{{ $currency }} {{ $unitPrice }}/{{$unitMeasure}}</span></div>
            <div> <div class="text-header-order">• Packing 包装:</div>{{$packing }}</div>
            <div><div class="text-header-order">• Payment 付款条款:</div> {{ $payment }}</div>
            <div><div class="text-header-order">• Port of Loading 装货港:</div> {{ $portLoading }}</div>
            <div><span class="text-header-order">• Latest date of shipment 最晚装运日期:</span> {{ $latestShipment }}</div>
            <div><div class="text-header-order">• Loading 装柜要求:</div> {{ $loading }} {{ $unitMeasure }} per 40'FT. HQ</div>
        </div>
    </div>

    {{--  other terms  --}}
    @if($contractTerms)
        <div style="margin-top: 35px">
            <div style="font-weight: 600;">Other Terms:</div>
            @foreach($contractTerms as $contractTerm)
                <div style="margin-top: 10px">{{ $contractTerm->term }}</div>
            @endforeach
        </div>
    @endif

    {{-- footer --}}
    <div style="margin-top: 35px">
        <table style="width: 100%">
            <tr style="width: 50%; text-align: center; font-weight: bold;">
                <td>THE BUYER</td>
                <td>THE SELLER</td>
            </tr>

            <tr style="width: 50%; text-align: center">
                @if($buyer)
                    <td>{{ $buyer->name }}</td>
                @endif
                @if($seller)
                    <td>{{ $seller->name }}</td>
                @endif
            </tr>
        </table>

        <div style="font-weight: bold;
    font-style: italic;
    font-size: 18px;
    text-align: center;
    margin-top: 50px;">
            Please sign with stamp and return one copy of this contract to
            operation@auswaste.com.au
        </div>
    </div>
</body>

</html>

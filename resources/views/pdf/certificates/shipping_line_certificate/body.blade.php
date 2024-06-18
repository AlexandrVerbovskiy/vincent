{{-- content --}}
<div style="font-weight: bold"><br/>TO WHOM IT MAY CONCERN<br/></div>

<div>
    <p>BL DATE : {{ \Carbon\Carbon::create($model->invoice_issue_date)->format('d/m/Y') }}</p>
    <p>B/L NO. : {{ $model->bl_mawb_number }}</p>
    <p>VESSEL : {{ $model->vessel ? $model->vessel->name . ' - IMO:' . $model->vessel->imo : null }} </p><br/>
    <p><b>L/C NO.: {{ $letterCredit['LC_NO'] }} DATE: {{$letterCredit['DATE']}}</b></p>
{{--    <p><b>TAX ID NUMBER:</b></p>--}}
    <p><b>CONTRACT ORDER NO.: {{ $letterCredit['CONTRACT_NO'] }}</b></p>
    <br/>
    <p>WE CERTIFY THAT</p>
    <p>THE CARRYING VESEEL IS NOT MORE THAN 25 YEARS OLD</p>
</div>


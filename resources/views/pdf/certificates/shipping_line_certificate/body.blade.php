{{-- content --}}
<div style="font-weight: bold"><br/>TO WHOM IT MAY CONCERN<br/></div>

<div>
    <p>BL DATE : {{ \Carbon\Carbon::create($model->invoice_issue_date)->format('d/m/Y') }}</p>
    <p>B/L NO. : {{ $model->bl_mawb_number }}</p>
    <p>VESSEL : {{ $model->vessel ? $model->vessel->name . ' - IMO:' . $model->vessel->imo : null }} </p><br/>
    <p><b>L/C NO.: {{ isset($letterCredit) ? $letterCredit['LC_NO'] : null }} DATE: {{ isset($letterCredit) ? $letterCredit['DATE'] : null }}</b></p>
{{--    <p><b>TAX ID NUMBER:</b></p>--}}
    <p><b>CONTRACT ORDER NO.: {{ isset($letterCredit) ? $letterCredit['CONTRACT_NO'] : null }}</b></p>
    <br/>
    <p>WE CERTIFY THAT</p>
    <p>THE CARRYING VESEEL IS NOT MORE THAN 25 YEARS OLD</p>
</div>


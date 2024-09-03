{{-- content --}}
<div style="font-weight: bold"><br/>{!! $certificate->content !!}<br/></div>

<div>
    <div style="margin-top: 55px;margin-bottom: 5px;font-weight: bold">LC NUMBER.: {{ isset($letterCredit) ? $letterCredit['LC_NO'] : null }}</div>
    <div style="margin-top: 5px;margin-bottom: 5px;font-weight: bold">MADE OUT TO:</div>
    <div style="margin-top: 5px;margin-bottom: 35px;font-weight: bold">ADDRESS</div>
</div>


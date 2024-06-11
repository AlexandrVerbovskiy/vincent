{{-- dates --}}
<br/>
@if(isset($model))
    <p style="font-weight: bold;">{{ \Carbon\Carbon::create($model->invoice_issue_date)->format('d/m/Y') }}</p>
@else
    <p style="font-weight: bold;">DD.MM.YYYY</p>
@endif
<br/>

{{-- dates --}}
<br/>
<table style="width: 100%;">
    <tr>
        @if(isset($model))
            <td style="width: 50%;text-align: left;font-weight: bold;">{{ \Carbon\Carbon::create($model->invoice_issue_date)->format('d/m/Y') }}</td>
        @else
            <td style="width: 50%;text-align: left;font-weight: bold;">DD.MM.YYYY</td>
        @endif
        <td style="width: 50%;text-align: right;font-weight: bold;">{{ $certificate->type }}</td>
    </tr>
</table>
<br/>

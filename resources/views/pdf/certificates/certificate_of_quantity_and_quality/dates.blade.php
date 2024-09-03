{{-- dates --}}
<table style="width: 100%;margin-top: 25px">
    <tr>
        @if(isset($model))
            <td style="width: 50%;text-align: left;font-weight: bold;">{{ \Carbon\Carbon::create($model->invoice_issue_date)->format('d/m/Y') }}</td>
        @else
            <td style="width: 50%;text-align: left;font-weight: bold;">DD.MM.YYYY</td>
        @endif
        <td style="width: 50%;text-align: right;font-weight: bold;">{{ isset($documentType) ? strtoupper($documentType) : 'ORIGINAl' }}</td>
    </tr>
</table>

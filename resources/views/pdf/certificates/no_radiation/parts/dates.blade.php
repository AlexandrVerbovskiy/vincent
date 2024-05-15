{{-- dates --}}
<table style="width: 100%;margin-top: 25px">
    <tr>
        <td style="width: 50%;text-align: left;font-weight: bold;">{{ \Carbon\Carbon::create($model->invoice_issue_date)->format('d/m/Y') }}</td>
        <td style="width: 50%;text-align: right;font-weight: bold;">{{ $certificate->type }}</td>
    </tr>
</table>

{{-- dates --}}
<table style="width: 100%;margin-top: 25px">
    <tr>
        <td style="width: 50%;text-align: left;font-weight: bold;">
            @if(isset($model))
                {{ \Carbon\Carbon::create($model->invoice_issue_date)->format('d/m/Y') }}
            @else
                DD.MM.YYYY
            @endif
        </td>
        <td style="width: 50%;text-align: right;font-weight: bold;">{{ $certificate->type }}</td>
    </tr>
</table>

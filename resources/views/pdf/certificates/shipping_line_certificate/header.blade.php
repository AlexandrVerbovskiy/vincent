{{-- header --}}
<table style="width: 100%;">
    <tr>
        <td colspan="4" style="text-align: center;border-bottom: 1px solid #000;"><b>AUSWASTE RECYCLING PTY LTD</b></td>
    </tr>
    <tr>
        <td colspan="4" style="text-align: center;border-bottom: 1px solid #000;">FACSIMILE TRANSMITTAL SHEET</td>
    </tr>
    <tr>
        <td colspan="2" style="width: 50%; border-bottom: 1px solid #000;">
            <p>TO:</p>
            <p><b>{{ $model->shippingCompany ? $model->shippingCompany->name : null}}</b></p>
        </td>
        <td colspan="2" style="width: 50%; border-bottom: 1px solid #000;">
            <p>FROM:</p>
            <p><b>{{ strtoupper(auth()->user()->first_name) }}</b></p>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="border-bottom: 1px solid #000;">
            <p>COMPANY:</p>
            <p>-</p>
        </td>
        <td colspan="2" style="border-bottom: 1px solid #000;">
            <p>DATE:</p>
            <p><b>{{ \Carbon\Carbon::now()->format('F j, Y') }}</b></p>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="border-bottom: 1px solid #000;">
            <p>FAX NUMBER:</p>
            <p>-</p>
        </td>
        <td colspan="2" style="border-bottom: 1px solid #000;">
            <p>TOTAL NO. OF PAGES INCLUDING COVER SHEET:</p>
            <p>-</p>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="border-bottom: 1px solid #000;">
            <p>PHONE NUMBER:</p>
            <p>-</p>
        </td>
        <td colspan="2" style="border-bottom: 1px solid #000;">
            <p>OUR REFERENCE NUMBER:</p>
            <p><b>{{ $model->prefix_invoice_number }}{{$model->invoice_number}}</b></p>
        </td>
    </tr>
    <tr>
        <td colspan="2" style="border-bottom: 1px solid #000;">
            <p>RE:</p>
            @if($model->shipment)
                <p><b>{{ $model->shipment->containers_number }} x {{ $model->shipment->container->name }} on {{ $model->vessel->name }}</b></p>
                @if($model->shipment->portLoading)
                    <p><b>from: {{ $model->shipment->portLoading->port_country_name }}</b></p>
                @endif
                @if($model->shipment->portDestination)
                    <p><b>to: {{ $model->shipment->portDestination->port_country_name }}</b></p>
                @endif
            @endif
        </td>
        <td colspan="2" style="border-bottom: 1px solid #000;">
            <p>YOUR REFERENCE NUMBER:</p>
            <p>{{ $model->shipment ? $model->shipment->booking_number : null }}</p>
        </td>
    </tr>
    <tr>
        <td style="border-bottom: 1px solid #000;">&#x25A2; URGENT</td>
        <td style="border-bottom: 1px solid #000;">&#x25A2; FOR REVIEW</td>
        <td style="border-bottom: 1px solid #000;">&#x25A2; PLEASE COMMENT</td>
        <td style="border-bottom: 1px solid #000;">&#x25A2; PLEASE REPLY</td>
    </tr>
</table>
<br/>
<p><b>Please arrange a Shipping Company Certificate as below:</b></p>

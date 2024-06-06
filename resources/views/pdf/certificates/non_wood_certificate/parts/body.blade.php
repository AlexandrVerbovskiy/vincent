{{-- content --}}
<div style="margin-top: 25px;margin-bottom: 25px;">{!! $certificate->content !!}</div>

<div>
    @if(isset($model))
        <div style="margin-top: 15px;font-weight: bold">DESCRIPTION AND QUANTITY OF GOODS:</div>
        @foreach($model->products as $product)
            <div style="font-weight: bold">{{ $product->quantity }}  {{ $model->unitMeasure->name }}  {{ $product->commodity->name }}</div>
        @endforeach
    @endif
    <div style="margin-top: 55px;margin-bottom: 35px;font-weight: bold">L/C No.</div>
</div>


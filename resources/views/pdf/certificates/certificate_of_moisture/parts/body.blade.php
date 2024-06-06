{{-- content --}}
<div style="margin-top: 25px;margin-bottom: 25px;">{!! $certificate->content !!}</div>

<div>
    @if(isset($model))
        <div style="margin-top: 15px;font-weight: bold">DESCRIPTION AND QUANTITY OF GOODS:</div>
        @if(count($model->products))
            @foreach($model->products as $product)
                <div style="font-weight: bold">{{ $product->quantity }}  {{ $model->unitMeasure->name }}  {{ $product->commodity->name }}</div>
            @endforeach
        @else
            <div style="font-weight: bold">xxx.xx MT RECYCLED PULP</div>
        @endif
    @endif
    <div style="margin-top: 55px;margin-bottom: 35px;font-weight: bold">L/C No.</div>
</div>


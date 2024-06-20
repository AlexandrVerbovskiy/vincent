{{-- content --}}
<div><br/>{!! $certificate->content !!}<br/></div>

<div>
    @if(isset($model))
        <div style="font-weight: bold">DESCRIPTION AND QUANTITY OF GOODS:</div>
        @if(count($model->products))
            @foreach($model->products as $product)
                <div style="font-weight: bold">{{ $product->quantity }}  {{ $model->unitMeasure->name }}  {{ $product->commodity->name }}</div>
            @endforeach
        @else
            <div style="font-weight: bold">xxx.xx MT RECYCLED PULP</div>
        @endif
    @endif
    <div style="font-weight: bold"><br/><br/><br/>L/C No.: {{ isset($letterCredit) ? $letterCredit['LC_NO'] : null }}</div>
</div>


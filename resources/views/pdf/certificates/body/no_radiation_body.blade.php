{{-- header --}}
<div>
    {!! $certificate->documentTitle->template !!}
</div>

{{-- header --}}
<div style="width: 100%">
    <span style="font-weight: bold">@php echo \Carbon\Carbon::create($certificate->date)->format('d/m/Y') @endphp</span>
    <span style="font-weight: bold">{{ $certificate->type }}</span>
</div>

{{-- title --}}
<div style="margin-top: 35px;margin-bottom: 65px;background-color: white">
    {!! $certificate->title->template !!}
</div>

{{-- content --}}
<div>
    {!! $certificate->content->template !!}
</div>

{{-- footer --}}
<div>
    <div style="margin-top: 55px;margin-bottom: 35px;font-weight: bold">L/C No.</div>
</div>

<div>
    <div style="margin-bottom: 25px;font-weight: bold">Yours truly</div>
    <div style="margin-bottom: 25px;font-weight: bold">BENEFICIARY</div>
    <div style="margin-bottom: 25px;font-weight: bold">AUSWASTE RECYCLING PTY LTD</div>
</div>


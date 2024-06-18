<x-mail::message>
    <div style="margin-bottom: 45px">
        {{ $user->first_name . ' ' . $user->last_name }} @if($user->role)({{$user->role->title}})@endif of <b>[ AUSWASTE RECYCLING PTY. LTD. ]</b> has shared the following documents with
        you,
        which you can download from the links provided:
    </div>
    @foreach($certificates as $certificate)
        <div style="margin-bottom: 20px;">
            <div style="display: block;text-align: center;">
                @php $certificateID = $certificate['id']; @endphp
                <a href="{{url("/download/certificate/docx/$certificateID")}}" style="text-decoration: none; text-align: center;">
                    <img alt="DOCX Icon" src="https://vince.dev.yeducoders.com/images/docx-file-icon.png">
                </a>
                <a href="{{ $certificate['pdf_url'] }}" target="_blank" style="text-decoration: none; text-align: center;">
                    <img alt="PDF Icon" src="https://vince.dev.yeducoders.com/images/pdf-file-icon.png">
                </a>
            </div>
            <div style="display: block;text-align: center;">{{ getFileNameFromLink($certificate['pdf_url']) }}</div>
        </div>
    @endforeach
    <div style="margin-top: 75px">Thanks,<br></div>
    {{ config('app.name') }}
</x-mail::message>

{{--<img alt="PDF Icon" src="{{ url(images/pdf-file-icon.png) }}">--}}
{{--<img alt="DOCX Icon" src="{{ url(images/docx-file-icon.png) }}">--}}

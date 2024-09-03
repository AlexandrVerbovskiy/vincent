<!DOCTYPE html>
<html>
<head>
    <title>{{ $htmlTitle }}</title>
    <style>
        @font-face {
            font-family: 'NotoSerifHK-ExtraLight';
            font-weight: normal;
            src: url({{ storage_path('fonts/Noto/NotoSerifHK-ExtraLight.ttf') }}) format('truetype');
        }

        @font-face {
            font-family: 'NotoSerifHK-ExtraLight';
            font-weight: bold;
            src: url({{ storage_path('fonts/Noto/NotoSerifHK-Bold.ttf') }}) format('truetype');
        }

        body {
            font-family: 'NotoSerifHK-ExtraLight', sans-serif;
            font-size: 11px;

            margin-left: 2mm;
            margin-right: 2mm;
        }

        p {
            margin: 0;
        }
    </style>
</head>

<body>
@php $slug = $certificate->certificateType->slug @endphp

@include("pdf.certificates.$slug.header", ['certificate' => $certificate])
@include("pdf.certificates.$slug.dates", ['certificate' => $certificate])
@include("pdf.certificates.$slug.title", ['certificate' => $certificate])
@include("pdf.certificates.$slug.body", ['certificate' => $certificate])
@include("pdf.certificates.$slug.footer",['certificate' => $certificate])
</body>

</html>

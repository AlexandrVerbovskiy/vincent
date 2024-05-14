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
            font-size: 14px;
        }
    </style>
</head>

<body>
    @include('pdf.certificates.no_radiation.parts.header', ['certificate' => $certificate])
    @include('pdf.certificates.no_radiation.parts.dates', ['certificate' => $certificate])
    @include('pdf.certificates.no_radiation.parts.title', ['certificate' => $certificate])
    @include('pdf.certificates.no_radiation.parts.body', ['certificate' => $certificate])
    @include('pdf.certificates.no_radiation.parts.footer',['certificate' => $certificate])
</body>

</html>

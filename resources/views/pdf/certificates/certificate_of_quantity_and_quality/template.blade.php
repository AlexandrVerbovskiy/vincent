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
        }

        p {
            margin: 0;
        }
    </style>
</head>

<body>
@include('pdf.certificates.certificate_of_quantity_and_quality.parts.header', ['certificate' => $certificate])
@include('pdf.certificates.certificate_of_quantity_and_quality.parts.dates', ['certificate' => $certificate])
@include('pdf.certificates.certificate_of_quantity_and_quality.parts.title', ['certificate' => $certificate])
@include('pdf.certificates.certificate_of_quantity_and_quality.parts.body', ['certificate' => $certificate])
@include('pdf.certificates.certificate_of_quantity_and_quality.parts.footer',['certificate' => $certificate])
</body>

</html>

<!DOCTYPE html>
<html>
<head>
    <title>PDF Report</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 5px; /* Adjust padding if needed */
            text-align: left;
            font-size: 10px; /* Reduce the font size */
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<h1>PDF Report</h1>

<table>
    <thead>
    <tr>
        <th>Code</th>
        <th>Name</th>
        <th>City</th>
        <th>Country</th>
        <th>Street</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Fax</th>
        <th>Sales Term</th>
{{--        <th>Created At</th>--}}
    </tr>
    </thead>
    <tbody>
    @foreach($models as $model)
        <tr>
            <td>{{ 1 }}</td>
            <td>{{2 }}</td>
            <td>{{3  }}</td>
            <td>{{ 4 }}</td>
            <td>{{5 }}</td>
            <td>{{ 6}}</td>
            <td>{{7 }}</td>
            <td>{{8}}</td>
            <td>{ 9}}</td>
{{--            <td>{{ $model->created_at->format('Y-m-d H:i:s') }}</td>--}}
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>

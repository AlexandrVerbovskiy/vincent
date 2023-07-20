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
        <th>Created At</th>
    </tr>
    </thead>
    <tbody>
    @foreach($models as $model)
        <tr>
            <td>{{ $model->code }}</td>
            <td>{{ $model->name }}</td>
            <td>{{ $model->city->name }}</td>
            <td>{{ $model->country->name }}</td>
            <td>{{ $model->street->name }}</td>
            <td>{{ $model->email }}</td>
            <td>{{ $model->phone }}</td>
            <td>{{ $model->fax }}</td>
            <td>{{ $model->sales_term }}</td>
            <td>{{ $model->created_at->format('Y-m-d H:i:s') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>

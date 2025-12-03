<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaints PDF</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Complaints Report</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Citizen</th>
                <th>Agency</th>
                <th>Type</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @foreach($complaints as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->citizen->name }}</td>
                <td>{{ $c->governmentAgency->name }}</td>
                <td>{{ $c->complaintType->name }}</td>
                <td>{{ $c->status }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>

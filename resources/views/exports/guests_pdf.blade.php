<!DOCTYPE html>
<html>
<head>
    <title>បញ្ជីចំណងដៃ</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; } /* DejaVu Sans ស្គាល់អក្សរខ្មែរខ្លះៗ */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>បញ្ជីចំណងដៃ</h2>
        <p>កាលបរិច្ឆេទចេញ: {{ date('d-M-Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ឈ្មោះ</th>
                <th>ប្រាក់រៀល</th>
                <th>ប្រាក់ដុល្លារ</th>
                <th>កាលបរិច្ឆេទ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($guests as $guest)
            <tr>
                <td>{{ $guest->name }}</td>
                <td>{{ number_format($guest->amount_riel) }}</td>
                <td>{{ number_format($guest->amount_usd, 2) }}</td>
                <td>{{ $guest->created_at->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
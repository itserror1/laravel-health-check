<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Health Check Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 30px;
            color: #333;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        .status-table {
            margin: 20px auto;
            width: 60%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0px 3px 6px rgba(0,0,0,0.1);
        }
        .status-table th, .status-table td {
            padding: 12px 20px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        .status-table th {
            background: #2c3e50;
            color: #fff;
        }
        .up {
            color: #27ae60;
            font-weight: bold;
        }
        .down {
            color: #e74c3c;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    <h1>Service Health Check</h1>
    <table class="status-table">
        <tr>
            <th>Service</th>
            <th>Status</th>
        </tr>
        @foreach($status as $service => $state)
            <tr>
                <td>{{ $service }}</td>
                <td class="{{ strtolower($state) }}">{{ $state }}</td>
            </tr>
        @endforeach
    </table>

    <div class="footer">
        Last checked at: <strong>{{ $checked_at }}</strong>
    </div>
</body>
</html>

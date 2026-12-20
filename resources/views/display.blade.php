<!DOCTYPE html>
<html>

<head>
    <title>Now Serving</title>
    <meta http-equiv="refresh" content="5">
    <style>
        body {
            font-family: Arial;
            text-align: center;
            background: #0f172a;
            color: white;
            margin-top: 80px;
        }

        h1 {
            font-size: 40px;
            letter-spacing: 4px;
            color: #94a3b8;
        }

        .number {
            font-size: 220px;
            font-weight: bold;
            line-height: 1;
        }

        p {
            font-size: 28px;
            color: #cbd5e1;
        }
    </style>
</head>

<body>
    <h1>NOW SERVING</h1>
    <div class="number">{{ $serving ? $serving->id : '--' }}</div>
    <p>{{ $waiting }} people waiting</p>
</body>

</html>
<!DOCTYPE html>
<html>

<head>
    <title>Admin - Clinic Queue</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef6f3;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: white;
            width: 90%;
            max-width: 420px;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #0f766e;
            margin: 0 0 20px;
        }

        .number {
            width: 140px;
            height: 140px;
            margin: 0 auto;
            border-radius: 50%;
            background: #ccfbf1;
            color: #0f766e;
            font-size: 64px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        p {
            color: #555;
            margin-top: 20px;
        }

        button {
            background: #0f766e;
            color: white;
            border: none;
            width: 100%;
            padding: 16px;
            font-size: 18px;
            border-radius: 12px;
            cursor: pointer;
            margin-top: 20px;
        }

        button:hover {
            background: #115e59;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Now Serving</h1>
        <div class="number">{{ $serving->number ?? '-' }}</div>
        <p>{{ $waiting }} person(s) waiting</p>
        <form method="POST" action="/admin/next">
            @csrf
            <button>Call Next</button>
        </form>

        <form method="POST" action="/admin/reset"
            onsubmit="return confirm('Reset queue? All tickets will be deleted and numbering starts at 1.')">
            @csrf
            <button type="submit"
                style="margin-top:15px; background:white; color:#dc2626; border:1px solid #dc2626; padding:10px 20px; border-radius:8px; cursor:pointer;">
                Reset Queue
            </button>
        </form>

        <form method="POST" action="/logout">
            @csrf
            <button type="submit"
                style="margin-top:10px; background:none; color:#64748b; border:none; cursor:pointer; text-decoration:underline;">
                Logout
            </button>
        </form>
    </div>
    <div style="position:fixed; bottom:20px; left:0; right:0; text-align:center;">
        <a href="/">Home</a> |
        <a href="/display" target="_blank">Open Display</a>
    </div>
</body>

</html>
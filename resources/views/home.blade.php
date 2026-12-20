<!DOCTYPE html>
<html>

<head>
    <title>Clinic Queue</title>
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

        .icon {
            font-size: 48px;
        }

        h1 {
            color: #0f766e;
            margin: 10px 0;
        }

        p {
            color: #555;
            line-height: 1.5;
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
        <div class="icon">🏥</div>
        <h1>Clinic Queue</h1>
        <p>Welcome. Take a number and wait for your turn to see the doctor.</p>
        <a href="/ticket">
            <button>Take a Number</button>
        </a>
        <p style="margin-top: 24px;">
            <a href="/admin" style="color: #0f766e; text-decoration: none; font-size: 14px;">Staff: Open Admin →</a>
        </p>
    </div>

    <div style="position:fixed; bottom:20px; left:0; right:0; text-align:center;">
        <a href="/display" target="_blank">Display</a>
    </div>

</body>

</html>
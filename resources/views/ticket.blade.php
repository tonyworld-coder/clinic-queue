<!DOCTYPE html>
<html>

<head>
    <title>Your Ticket</title>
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
            line-height: 1.5;
            margin-top: 20px;
        }

        button {
            background: white;
            color: #0f766e;
            border: 2px solid #0f766e;
            width: 100%;
            padding: 14px;
            font-size: 16px;
            border-radius: 12px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #f0fdfa;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Your Number Is</h1>
        <div class="number">{{ $ticket->number }}</div>
        <p>Please wait. We will call your number when it is your turn.</p>
        <a href="/">
            <button>Back to Home</button>
        </a>
    </div>
</body>

</html>
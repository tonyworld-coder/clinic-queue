<!DOCTYPE html>
<html>

<head>
    <title>Staff Login - Clinic Queue</title>
    <style>
        body {
            font-family: Arial;
            background: #eef6f7;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .card {
            background: white;
            padding: 40px;
            border-radius: 16px;
            text-align: center;
            width: 340px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #0f766e;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            background: #14b8a6;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .error {
            color: #dc2626;
        }
    </style>
</head>

<body>
    <div class="card">
        <h1>Staff Login</h1>
        @if(session('error'))
            <p class="error">{{ session('error') }}</p>
        @endif
        <form method="POST" action="/login">
            @csrf
            <input type="password" name="password" placeholder="Staff password" required>
            <button type="submit">Login</button>
        </form>
        <p><a href="/">Back to Home</a></p>
    </div>
</body>

</html>
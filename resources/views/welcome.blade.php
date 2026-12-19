<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Artical</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: sans-serif;
            background: #fff;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 24px;
        }
        h1 {
            font-size: 42px;
            font-weight: 700;
            color: #1b1b18;
            letter-spacing: -1px;
        }
        .buttons { display: flex; gap: 12px; }
        a.login {
            padding: 10px 28px;
            border: 2px solid #1b1b18;
            color: #1b1b18;
            background: #fff;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
        }
        a.register {
            padding: 10px 28px;
            border: 2px solid #1b1b18;
            color: #fff;
            background: #1b1b18;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <h1>Artical</h1>
    <div class="buttons">
        <a href="{{ route('login') }}" class="login">Login</a>
        <a href="{{ route('register') }}" class="register">Register</a>
    </div>
</body>
</html>

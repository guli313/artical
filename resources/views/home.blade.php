<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; background: #f5f5f5; }
        .navbar {
            background: #1b1b18;
            color: #fff;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a { color: #fff; text-decoration: none; font-size: 14px; }
        .content { padding: 40px 32px; }
        h1 { font-size: 28px; color: #1b1b18; margin-bottom: 8px; }
        p { color: #706f6c; }
    </style>
</head>
<body>
    <div class="navbar">
        <span>User Dashboard</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" style="background:none; border:none; color:#fff; cursor:pointer; font-size:14px;">
                Logout
            </button>
        </form>
    </div>
    <div class="content">
        <h1>Welcome, {{ auth()->user()->name }}!</h1>
        <p>You are logged in as <strong>User</strong>.</p>
    </div>
</body>
</html>

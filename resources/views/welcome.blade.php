<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body style="margin:0; font-family: sans-serif; background:#f5f5f5; display:flex; justify-content:center; align-items:center; min-height:100vh;">

    <div style="display:flex; gap:16px;">

        @if (Route::has('login'))
            <a href="{{ route('login') }}"
               style="padding:12px 30px; border:2px solid #333; color:#333; background:transparent; border-radius:8px; font-size:15px; font-weight:600; text-decoration:none;">
                Log in
            </a>
        @endif

        @if (Route::has('register'))
            <a href="{{ route('register') }}"
               style="padding:12px 30px; border:2px solid #333; color:#fff; background:#333; border-radius:8px; font-size:15px; font-weight:600; text-decoration:none;">
                Register
            </a>
        @endif

    </div>

</body>
</html>

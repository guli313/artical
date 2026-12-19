<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add User</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; background: #f5f5f5; }
        .navbar {
            background: #1b1b18; color: #fff;
            padding: 16px 32px; display: flex;
            justify-content: space-between; align-items: center;
        }
        .navbar a { color: #fff; text-decoration: none; font-size: 14px; }
        .content { padding: 32px; max-width: 500px; }
        h1 { font-size: 22px; color: #1b1b18; margin-bottom: 24px; }
        label { display: block; font-size: 14px; color: #555; margin-bottom: 6px; }
        input, select {
            width: 100%; padding: 10px 14px;
            border: 1px solid #ddd; border-radius: 8px;
            font-size: 14px; margin-bottom: 16px;
        }
        input:focus, select:focus { outline: none; border-color: #333; }
        .btn-submit {
            padding: 11px 28px; background: #1b1b18;
            color: #fff; border: none; border-radius: 8px;
            font-size: 15px; font-weight: 600; cursor: pointer; margin-right: 10px;
        }
        .btn-cancel {
            padding: 11px 28px; background: transparent;
            color: #1b1b18; border: 2px solid #1b1b18;
            border-radius: 8px; font-size: 15px; font-weight: 600;
            text-decoration: none;
        }
        .error { color: red; font-size: 12px; margin-top: -12px; margin-bottom: 12px; }
    </style>
</head>
<body>

<div class="navbar">
    <span>Add New User</span>
    <a href="{{ route('admin.dashboard') }}">← Back</a>
</div>

<div class="content">
    <h1>Create User</h1>
    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        <label>Name</label>
        <input type="text" name="name" value="{{ old('name') }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label>Password</label>
        <input type="password" name="password" required>
        @error('password') <div class="error">{{ $message }}</div> @enderror

        <label>Role</label>
        <select name="role">
            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        @error('role') <div class="error">{{ $message }}</div> @enderror

        <button type="submit" class="btn-submit">Create</button>
        <a href="{{ route('admin.dashboard') }}" class="btn-cancel">Cancel</a>
    </form>
</div>

</body>
</html>

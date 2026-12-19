<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>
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
        .navbar span { font-size: 18px; font-weight: 600; }
        .navbar form button {
            background: none; border: 1px solid #fff;
            color: #fff; padding: 6px 16px; border-radius: 6px;
            cursor: pointer; font-size: 14px;
        }

        .content { padding: 32px; }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .top-bar h1 { font-size: 24px; color: #1b1b18; }

        .btn-add {
            background: #1b1b18; color: #fff;
            padding: 10px 20px; border-radius: 8px;
            text-decoration: none; font-size: 14px; font-weight: 600;
        }

        .alert {
            padding: 12px 16px; border-radius: 8px;
            margin-bottom: 20px; font-size: 14px;
            background: #d4edda; color: #155724; border: 1px solid #c3e6cb;
        }

        table {
            width: 100%; border-collapse: collapse;
            background: #fff; border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        thead { background: #1b1b18; color: #fff; }
        th { padding: 14px 16px; text-align: left; font-size: 14px; }
        td { padding: 12px 16px; font-size: 14px; border-bottom: 1px solid #f0f0f0; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }

        .badge {
            padding: 4px 10px; border-radius: 20px;
            font-size: 12px; font-weight: 600;
        }
        .badge-admin { background: #fff3cd; color: #856404; }
        .badge-user  { background: #d1ecf1; color: #0c5460; }

        .btn-edit {
            padding: 6px 14px; border-radius: 6px;
            background: #0d6efd; color: #fff;
            text-decoration: none; font-size: 13px; margin-right: 6px;
        }
        .btn-delete {
            padding: 6px 14px; border-radius: 6px;
            background: #dc3545; color: #fff;
            border: none; font-size: 13px; cursor: pointer;
        }
    </style>
</head>
<body>

<div class="navbar">
    <span>Admin Dashboard</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</div>

<div class="content">
    <div class="top-bar">
        <h1>All Users ({{ $users->count() }})</h1>
        <a href="{{ route('admin.users.create') }}" class="btn-add">+ Add User</a>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="badge badge-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                </td>
                <td>{{ $user->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit">Edit</a>
                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Delete {{ $user->name }}?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>

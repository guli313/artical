<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard — Artical</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: 240px; height: 100vh;
            background: #1a1a2e;
            display: flex; flex-direction: column;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 24px 24px 20px;
            font-size: 20px; font-weight: 800; color: #fff;
            border-bottom: 1px solid #252545;
        }
        .sidebar-brand span { color: #e94560; }
        .sidebar-menu { padding: 20px 0; flex: 1; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 24px;
            color: #8888aa; text-decoration: none;
            font-size: 14px; font-weight: 500;
            transition: all 0.2s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #252545; color: #fff;
            border-left: 3px solid #e94560;
        }
        .sidebar-menu a .icon { font-size: 16px; width: 20px; }
        .sidebar-bottom {
            padding: 20px 24px;
            border-top: 1px solid #252545;
        }
        .user-info { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
        .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: #e94560; color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 15px;
        }
        .user-info .name { font-size: 13px; color: #fff; font-weight: 600; }
        .user-info .role { font-size: 11px; color: #e94560; font-weight: 600; }
        .btn-logout {
            width: 100%; padding: 9px; background: transparent;
            border: 1px solid #444; color: #888; border-radius: 7px;
            cursor: pointer; font-size: 13px; transition: all 0.2s;
        }
        .btn-logout:hover { border-color: #e94560; color: #e94560; }

        /* Main */
        .main { margin-left: 240px; min-height: 100vh; }

        /* Topbar */
        .topbar {
            background: #fff; padding: 18px 32px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .topbar h1 { font-size: 20px; color: #1b1b18; font-weight: 700; }
        .btn-add {
            padding: 10px 22px; background: #e94560;
            color: #fff; border-radius: 8px;
            text-decoration: none; font-size: 14px; font-weight: 600;
        }
        .btn-add:hover { background: #c0392b; }

        /* Content */
        .content { padding: 28px 32px; }

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; margin-bottom: 28px; }
        .stat-card {
            background: #fff; border-radius: 12px; padding: 22px 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            border-left: 4px solid #eee;
        }
        .stat-card.blue   { border-left-color: #3498db; }
        .stat-card.green  { border-left-color: #27ae60; }
        .stat-card.orange { border-left-color: #f39c12; }
        .stat-card.red    { border-left-color: #e94560; }
        .stat-card .label { font-size: 12px; color: #aaa; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .stat-card .number { font-size: 32px; font-weight: 800; color: #1b1b18; }

        /* Alert */
        .alert { padding: 12px 18px; background: #d4edda; color: #155724; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }

        /* Table */
        .section-title { font-size: 16px; font-weight: 700; color: #1b1b18; margin-bottom: 14px; }
        .table-wrap { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f8f9fa; }
        th { padding: 14px 18px; text-align: left; font-size: 12px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 14px 18px; font-size: 14px; color: #333; border-top: 1px solid #f5f5f5; }
        tr:hover td { background: #fafafa; }
        .badge {
            padding: 4px 12px; border-radius: 20px;
            font-size: 11px; font-weight: 700; text-transform: uppercase;
        }
        .badge-admin { background: #fde8ec; color: #c0392b; }
        .badge-user  { background: #e8f4fd; color: #2980b9; }
        .btn-edit   { padding: 6px 14px; background: #3498db; color: #fff; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; margin-right: 6px; }
        .btn-delete { padding: 6px 14px; background: #e94560; color: #fff; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">Art<span>i</span>cal <small style="font-size:11px; color:#e94560;">ADMIN</small></div>
    <div class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}" class="active">
            <span class="icon">📊</span> Dashboard
        </a>
        <a href="{{ route('admin.articles') }}">
            <span class="icon">📝</span> Articles
        </a>
        <a href="{{ route('admin.users.create') }}">
            <span class="icon">➕</span> Add User
        </a>
    </div>
    <div class="sidebar-bottom">
        <div class="user-info">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">Administrator</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">↩ Logout</button>
        </form>
    </div>
</div>

<!-- Main -->
<div class="main">
    <div class="topbar">
        <h1>User Management</h1>
        <a href="{{ route('admin.users.create') }}" class="btn-add">+ Add User</a>
    </div>

    <div class="content">
        @php
            $totalUsers    = \App\Models\User::count();
            $totalArticles = \App\Models\Article::count();
            $pending       = \App\Models\Article::where('status','pending')->count();
            $published     = \App\Models\Article::where('status','approved')->count();
        @endphp

        <!-- Stats -->
        <div class="stats">
            <div class="stat-card blue">
                <div class="label">Total Users</div>
                <div class="number">{{ $totalUsers }}</div>
            </div>
            <div class="stat-card green">
                <div class="label">Total Articles</div>
                <div class="number">{{ $totalArticles }}</div>
            </div>
            <div class="stat-card orange">
                <div class="label">Pending Review</div>
                <div class="number">{{ $pending }}</div>
            </div>
            <div class="stat-card red">
                <div class="label">Published</div>
                <div class="number">{{ $published }}</div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert">✓ {{ session('success') }}</div>
        @endif

        <!-- Users Table -->
        <div class="section-title">All Users</div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:32px; height:32px; border-radius:50%; background:#e94560; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:13px;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                {{ $user->name }}
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge badge-{{ $user->role }}">{{ ucfirst($user->role) }}</span></td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-edit">Edit</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete"
                                    onclick="return confirm('Delete {{ $user->name }}?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>

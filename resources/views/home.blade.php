<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — Artical</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; }

        /* Sidebar */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: 240px; height: 100vh;
            background: #1b1b18;
            display: flex; flex-direction: column;
            padding: 0;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 24px 24px 20px;
            font-size: 22px; font-weight: 800;
            color: #fff; letter-spacing: -0.5px;
            border-bottom: 1px solid #333;
        }
        .sidebar-brand span { color: #e74c3c; }
        .sidebar-menu { padding: 20px 0; flex: 1; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 24px;
            color: #aaa; text-decoration: none;
            font-size: 14px; font-weight: 500;
            transition: all 0.2s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: #2d2d2a; color: #fff;
            border-left: 3px solid #e74c3c;
        }
        .sidebar-menu a .icon { font-size: 16px; width: 20px; }
        .sidebar-bottom {
            padding: 20px 24px;
            border-top: 1px solid #333;
        }
        .user-info { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
        .avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: #e74c3c; color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 15px;
        }
        .user-info .name { font-size: 13px; color: #fff; font-weight: 600; }
        .user-info .role { font-size: 11px; color: #888; }
        .btn-logout {
            width: 100%; padding: 9px;
            background: transparent; border: 1px solid #444;
            color: #aaa; border-radius: 7px;
            cursor: pointer; font-size: 13px;
            transition: all 0.2s;
        }
        .btn-logout:hover { border-color: #e74c3c; color: #e74c3c; }

        /* Main */
        .main { margin-left: 240px; min-height: 100vh; }

        /* Topbar */
        .topbar {
            background: #fff;
            padding: 18px 32px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .topbar h1 { font-size: 20px; color: #1b1b18; font-weight: 700; }
        .btn-write {
            padding: 10px 22px; background: #e74c3c;
            color: #fff; border-radius: 8px;
            text-decoration: none; font-size: 14px; font-weight: 600;
            transition: background 0.2s;
        }
        .btn-write:hover { background: #c0392b; }

        /* Content */
        .content { padding: 28px 32px; }

        /* Stats */
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 28px; }
        .stat-card {
            background: #fff; border-radius: 12px;
            padding: 22px 24px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }
        .stat-card .label { font-size: 12px; color: #aaa; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .stat-card .number { font-size: 32px; font-weight: 800; color: #1b1b18; }
        .stat-card.pending .number { color: #f39c12; }
        .stat-card.approved .number { color: #27ae60; }
        .stat-card.rejected .number { color: #e74c3c; }

        /* Recent Articles */
        .section-title { font-size: 16px; font-weight: 700; color: #1b1b18; margin-bottom: 14px; }
        .article-list { background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        .article-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 16px 22px; border-bottom: 1px solid #f5f5f5;
        }
        .article-row:last-child { border-bottom: none; }
        .article-title { font-size: 14px; font-weight: 600; color: #1b1b18; margin-bottom: 3px; }
        .article-date { font-size: 12px; color: #aaa; }
        .badge {
            padding: 4px 12px; border-radius: 20px;
            font-size: 11px; font-weight: 700; text-transform: uppercase;
        }
        .badge-pending  { background: #fff3cd; color: #856404; }
        .badge-approved { background: #d4edda; color: #155724; }
        .badge-rejected { background: #f8d7da; color: #721c24; }
        .empty-state { padding: 40px; text-align: center; color: #aaa; font-size: 14px; }
        .empty-state a { color: #e74c3c; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">Art<span>i</span>cal</div>
    <div class="sidebar-menu">
        <a href="{{ route('home') }}" class="active">
            <span class="icon">🏠</span> Dashboard
        </a>
        <a href="{{ route('articles.index') }}">
            <span class="icon">📝</span> My Articles
        </a>
        <a href="{{ route('articles.create') }}">
            <span class="icon">✏️</span> Write Article
        </a>
    </div>
    <div class="sidebar-bottom">
        <div class="user-info">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="name">{{ auth()->user()->name }}</div>
                <div class="role">User</div>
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
        <h1>Dashboard</h1>
        <a href="{{ route('articles.create') }}" class="btn-write">+ Write Article</a>
    </div>

    <div class="content">
        @php
            $articles = auth()->user()->articles;
            $total    = $articles->count();
            $pending  = $articles->where('status', 'pending')->count();
            $approved = $articles->where('status', 'approved')->count();
            $rejected = $articles->where('status', 'rejected')->count();
        @endphp

        <!-- Stats -->
        <div class="stats">
            <div class="stat-card">
                <div class="label">Total Articles</div>
                <div class="number">{{ $total }}</div>
            </div>
            <div class="stat-card pending">
                <div class="label">Pending</div>
                <div class="number">{{ $pending }}</div>
            </div>
            <div class="stat-card approved">
                <div class="label">Published</div>
                <div class="number">{{ $approved }}</div>
            </div>
        </div>

        <!-- Recent Articles -->
        <div class="section-title">Recent Articles</div>
        <div class="article-list">
            @forelse($articles->sortByDesc('created_at')->take(5) as $article)
                <div class="article-row">
                    <div>
                        <div class="article-title">{{ $article->title }}</div>
                        <div class="article-date">{{ $article->created_at->format('d M Y') }}</div>
                    </div>
                    <span class="badge badge-{{ $article->status }}">{{ ucfirst($article->status) }}</span>
                </div>
            @empty
                <div class="empty-state">
                    No articles yet. <a href="{{ route('articles.create') }}">Write your first one!</a>
                </div>
            @endforelse
        </div>
    </div>
</div>

</body>
</html>

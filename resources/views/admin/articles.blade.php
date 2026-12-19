<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Article Moderation — Artical</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f2f5; }
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: 240px; height: 100vh; background: #1a1a2e;
            display: flex; flex-direction: column; z-index: 100;
        }
        .sidebar-brand { padding: 24px 24px 20px; font-size: 20px; font-weight: 800; color: #fff; border-bottom: 1px solid #252545; }
        .sidebar-brand span { color: #e94560; }
        .sidebar-menu { padding: 20px 0; flex: 1; }
        .sidebar-menu a { display: flex; align-items: center; gap: 12px; padding: 12px 24px; color: #8888aa; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: #252545; color: #fff; border-left: 3px solid #e94560; }
        .sidebar-menu a .icon { font-size: 16px; width: 20px; }
        .sidebar-bottom { padding: 20px 24px; border-top: 1px solid #252545; }
        .user-info { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; }
        .avatar { width: 36px; height: 36px; border-radius: 50%; background: #e94560; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 15px; }
        .user-info .name { font-size: 13px; color: #fff; font-weight: 600; }
        .user-info .role { font-size: 11px; color: #e94560; font-weight: 600; }
        .btn-logout { width: 100%; padding: 9px; background: transparent; border: 1px solid #444; color: #888; border-radius: 7px; cursor: pointer; font-size: 13px; transition: all 0.2s; }
        .btn-logout:hover { border-color: #e94560; color: #e94560; }

        .main { margin-left: 240px; min-height: 100vh; }
        .topbar { background: #fff; padding: 18px 32px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }
        .topbar h1 { font-size: 20px; color: #1b1b18; font-weight: 700; }

        .content { padding: 28px 32px; }
        .alert { padding: 12px 18px; background: #d4edda; color: #155724; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }

        /* Tabs */
        .tabs { display: flex; gap: 4px; margin-bottom: 24px; background: #fff; border-radius: 10px; padding: 6px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); width: fit-content; }
        .tab-btn { padding: 8px 20px; border-radius: 7px; border: none; font-size: 13px; font-weight: 600; cursor: pointer; background: transparent; color: #888; transition: all 0.2s; }
        .tab-btn.active { background: #e94560; color: #fff; }

        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .card {
            background: #fff; border-radius: 12px; padding: 20px 24px;
            margin-bottom: 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            display: flex; justify-content: space-between; align-items: flex-start; gap: 20px;
        }
        .card-left { flex: 1; }
        .card h3 { font-size: 16px; color: #1b1b18; margin-bottom: 4px; font-weight: 700; }
        .card .meta { font-size: 12px; color: #aaa; margin-bottom: 10px; }
        .card .preview { font-size: 14px; color: #555; line-height: 1.6; }
        .card-actions { display: flex; flex-direction: column; gap: 8px; min-width: 100px; }
        .btn-approve { padding: 8px 18px; background: #27ae60; color: #fff; border: none; border-radius: 7px; font-size: 13px; font-weight: 600; cursor: pointer; width: 100%; }
        .btn-approve:hover { background: #219a52; }
        .btn-reject  { padding: 8px 18px; background: #e94560; color: #fff; border: none; border-radius: 7px; font-size: 13px; font-weight: 600; cursor: pointer; width: 100%; }
        .btn-reject:hover { background: #c0392b; }
        .badge { padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .badge-approved { background: #d4edda; color: #155724; }
        .badge-rejected { background: #f8d7da; color: #721c24; }
        .badge-pending  { background: #fff3cd; color: #856404; }
        .empty { color: #bbb; font-size: 14px; text-align: center; padding: 40px; background: #fff; border-radius: 12px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">Art<span>i</span>cal <small style="font-size:11px; color:#e94560;">ADMIN</small></div>
    <div class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}"><span class="icon">📊</span> Dashboard</a>
        <a href="{{ route('admin.articles') }}" class="active"><span class="icon">📝</span> Articles</a>
        <a href="{{ route('admin.users.create') }}"><span class="icon">➕</span> Add User</a>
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

<div class="main">
    <div class="topbar">
        <h1>Article Moderation</h1>
        <div style="display:flex; gap:12px; font-size:13px; color:#aaa;">
            <span>⏳ Pending: <strong style="color:#f39c12;">{{ $pending->count() }}</strong></span>
            <span>✅ Approved: <strong style="color:#27ae60;">{{ $approved->count() }}</strong></span>
            <span>❌ Rejected: <strong style="color:#e94560;">{{ $rejected->count() }}</strong></span>
        </div>
    </div>

    <div class="content">
        @if(session('success'))
            <div class="alert">✓ {{ session('success') }}</div>
        @endif

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('pending')">⏳ Pending ({{ $pending->count() }})</button>
            <button class="tab-btn" onclick="showTab('approved')">✅ Approved ({{ $approved->count() }})</button>
            <button class="tab-btn" onclick="showTab('rejected')">❌ Rejected ({{ $rejected->count() }})</button>
        </div>

        <!-- Pending -->
        <div id="tab-pending" class="tab-content active">
            @forelse($pending as $article)
                <div class="card">
                    <div class="card-left">
                        <h3>{{ $article->title }}</h3>
                        <div class="meta">✍️ {{ $article->user->name }} &nbsp;·&nbsp; {{ $article->created_at->format('d M Y, h:i A') }}</div>
                        <div class="preview">{{ Str::limit($article->body, 180) }}</div>
                    </div>
                    <div class="card-actions">
                        <form method="POST" action="{{ route('admin.articles.approve', $article->id) }}">
                            @csrf
                            <button type="submit" class="btn-approve">✓ Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.articles.reject', $article->id) }}">
                            @csrf
                            <button type="submit" class="btn-reject">✗ Reject</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty">🎉 No pending articles to review!</div>
            @endforelse
        </div>

        <!-- Approved -->
        <div id="tab-approved" class="tab-content">
            @forelse($approved as $article)
                <div class="card">
                    <div class="card-left">
                        <h3>{{ $article->title }} &nbsp;<span class="badge badge-approved">Published</span></h3>
                        <div class="meta">✍️ {{ $article->user->name }} &nbsp;·&nbsp; {{ $article->created_at->format('d M Y') }}</div>
                        <div class="preview">{{ Str::limit($article->body, 150) }}</div>
                    </div>
                </div>
            @empty
                <div class="empty">No approved articles yet.</div>
            @endforelse
        </div>

        <!-- Rejected -->
        <div id="tab-rejected" class="tab-content">
            @forelse($rejected as $article)
                <div class="card">
                    <div class="card-left">
                        <h3>{{ $article->title }} &nbsp;<span class="badge badge-rejected">Rejected</span></h3>
                        <div class="meta">✍️ {{ $article->user->name }} &nbsp;·&nbsp; {{ $article->created_at->format('d M Y') }}</div>
                        <div class="preview">{{ Str::limit($article->body, 150) }}</div>
                    </div>
                    <div class="card-actions">
                        <form method="POST" action="{{ route('admin.articles.approve', $article->id) }}">
                            @csrf
                            <button type="submit" class="btn-approve">✓ Approve</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="empty">No rejected articles.</div>
            @endforelse
        </div>
    </div>
</div>

<script>
    function showTab(tab) {
        document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
        document.getElementById('tab-' + tab).classList.add('active');
        event.target.classList.add('active');
    }
</script>

</body>
</html>

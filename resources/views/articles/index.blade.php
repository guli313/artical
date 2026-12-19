<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Articles</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; background: #f5f5f5; }
        .navbar {
            background: #1b1b18; color: #fff;
            padding: 16px 32px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .navbar span { font-size: 18px; font-weight: 700; }
        .navbar-right { display: flex; gap: 12px; align-items: center; }
        .navbar a { color: #fff; text-decoration: none; font-size: 14px; padding: 7px 18px; border: 1px solid #fff; border-radius: 6px; }
        .navbar form button { background: none; border: 1px solid #fff; color: #fff; padding: 7px 18px; border-radius: 6px; cursor: pointer; font-size: 14px; }
        .content { padding: 32px; max-width: 800px; margin: 0 auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        h1 { font-size: 24px; color: #1b1b18; }
        .btn-new { padding: 10px 22px; background: #1b1b18; color: #fff; border-radius: 8px; text-decoration: none; font-size: 14px; font-weight: 600; }
        .alert { padding: 12px 16px; background: #d4edda; color: #155724; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .article-card { background: #fff; border-radius: 10px; padding: 20px 24px; margin-bottom: 14px; box-shadow: 0 1px 4px rgba(0,0,0,0.07); }
        .article-card h2 { font-size: 18px; color: #1b1b18; margin-bottom: 6px; }
        .article-card p { font-size: 13px; color: #aaa; margin-bottom: 14px; }
        .article-card .body-preview { font-size: 14px; color: #555; margin-bottom: 16px; line-height: 1.6; }
        .actions { display: flex; gap: 10px; }
        .btn-view { padding: 6px 16px; background: #1b1b18; color: #fff; border-radius: 6px; text-decoration: none; font-size: 13px; }
        .btn-edit { padding: 6px 16px; background: #0d6efd; color: #fff; border-radius: 6px; text-decoration: none; font-size: 13px; }
        .btn-delete { padding: 6px 16px; background: #dc3545; color: #fff; border: none; border-radius: 6px; font-size: 13px; cursor: pointer; }
        .empty { color: #aaa; font-size: 15px; text-align: center; margin-top: 60px; }
    </style>
</head>
<body>
    <div class="navbar">
        <span>Artical</span>
        <div class="navbar-right">
            <a href="{{ route('home') }}">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div class="content">
        <div class="top-bar">
            <h1>My Articles ({{ $articles->count() }})</h1>
            <a href="{{ route('articles.create') }}" class="btn-new">+ New Article</a>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @forelse($articles as $article)
            <div class="article-card">
                <h2>{{ $article->title }}</h2>
                <p>
                    {{ $article->created_at->format('d M Y') }} &nbsp;·&nbsp;
                    @if($article->status === 'pending')
                        <span style="background:#fff3cd; color:#856404; padding:2px 10px; border-radius:20px; font-size:12px; font-weight:600;">⏳ Pending</span>
                    @elseif($article->status === 'approved')
                        <span style="background:#d4edda; color:#155724; padding:2px 10px; border-radius:20px; font-size:12px; font-weight:600;">✅ Published</span>
                    @else
                        <span style="background:#f8d7da; color:#721c24; padding:2px 10px; border-radius:20px; font-size:12px; font-weight:600;">❌ Rejected</span>
                    @endif
                </p>
                <div class="body-preview">{{ Str::limit($article->body, 120) }}</div>
                <div class="actions">
                    <a href="{{ route('articles.show', $article->id) }}" class="btn-view">View</a>
                    <a href="{{ route('articles.edit', $article->id) }}" class="btn-edit">Edit</a>
                    <form method="POST" action="{{ route('articles.destroy', $article->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Delete this article?')">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty">No articles yet. <a href="{{ route('articles.create') }}">Write your first one!</a></div>
        @endforelse
    </div>
</body>
</html>

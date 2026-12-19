<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $article->title }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; background: #f5f5f5; }
        .navbar { background: #1b1b18; color: #fff; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
        .navbar span { font-size: 18px; font-weight: 700; }
        .navbar a { color: #fff; text-decoration: none; font-size: 14px; }
        .content { padding: 40px 32px; max-width: 700px; margin: 0 auto; background: #fff; margin-top: 32px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
        h1 { font-size: 28px; color: #1b1b18; margin-bottom: 10px; line-height: 1.3; }
        .meta { font-size: 13px; color: #aaa; margin-bottom: 28px; }
        .body { font-size: 16px; color: #333; line-height: 1.8; white-space: pre-wrap; }
        .actions { display: flex; gap: 10px; margin-top: 32px; padding-top: 20px; border-top: 1px solid #eee; }
        .btn-edit { padding: 8px 20px; background: #0d6efd; color: #fff; border-radius: 6px; text-decoration: none; font-size: 14px; }
        .btn-delete { padding: 8px 20px; background: #dc3545; color: #fff; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; }
        .btn-back { padding: 8px 20px; background: transparent; color: #1b1b18; border: 1.5px solid #1b1b18; border-radius: 6px; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="navbar">
        <span>Artical</span>
        <a href="{{ route('articles.index') }}">← My Articles</a>
    </div>

    <div class="content">
        <h1>{{ $article->title }}</h1>
        <div class="meta">By {{ $article->user->name }} &nbsp;·&nbsp; {{ $article->created_at->format('d M Y') }}</div>
        <div class="body">{{ $article->body }}</div>

        @if(auth()->id() === $article->user_id)
        <div class="actions">
            <a href="{{ route('articles.edit', $article->id) }}" class="btn-edit">Edit</a>
            <form method="POST" action="{{ route('articles.destroy', $article->id) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete" onclick="return confirm('Delete this article?')">Delete</button>
            </form>
            <a href="{{ route('articles.index') }}" class="btn-back">Back</a>
        </div>
        @endif
    </div>
</body>
</html>

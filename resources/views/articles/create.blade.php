<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Write Article</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: sans-serif; background: #f5f5f5; }
        .navbar { background: #1b1b18; color: #fff; padding: 16px 32px; display: flex; justify-content: space-between; align-items: center; }
        .navbar span { font-size: 18px; font-weight: 700; }
        .navbar a { color: #fff; text-decoration: none; font-size: 14px; }
        .content { padding: 32px; max-width: 700px; margin: 0 auto; }
        h1 { font-size: 24px; color: #1b1b18; margin-bottom: 24px; }
        label { display: block; font-size: 14px; color: #555; margin-bottom: 6px; font-weight: 600; }
        input[type=text], textarea {
            width: 100%; padding: 12px 14px;
            border: 1px solid #ddd; border-radius: 8px;
            font-size: 15px; margin-bottom: 20px;
            font-family: sans-serif; outline: none;
        }
        input[type=text]:focus, textarea:focus { border-color: #1b1b18; }
        textarea { height: 260px; resize: vertical; line-height: 1.6; }
        .error { color: red; font-size: 12px; margin-top: -16px; margin-bottom: 14px; }
        .actions { display: flex; gap: 12px; }
        .btn-submit { padding: 12px 28px; background: #1b1b18; color: #fff; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer; }
        .btn-cancel { padding: 12px 28px; background: transparent; color: #1b1b18; border: 2px solid #1b1b18; border-radius: 8px; font-size: 15px; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
    <div class="navbar">
        <span>Artical</span>
        <a href="{{ route('articles.index') }}">← My Articles</a>
    </div>

    <div class="content">
        <h1>Write New Article</h1>
        <form method="POST" action="{{ route('articles.store') }}">
            @csrf

            <label>Title</label>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="Enter article title..." required>
            @error('title') <div class="error">{{ $message }}</div> @enderror

            <label>Content</label>
            <textarea name="body" placeholder="Write your article here..." required>{{ old('body') }}</textarea>
            @error('body') <div class="error">{{ $message }}</div> @enderror

            <div class="actions">
                <button type="submit" class="btn-submit">Publish</button>
                <a href="{{ route('articles.index') }}" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>

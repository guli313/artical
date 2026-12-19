<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;

class ArticleController extends Controller
{
    // GET /api/admin/articles
    public function index()
    {
        $articles = Article::with('user:id,name,email')->latest()->get()->map(fn($a) => [
            'id'         => $a->id,
            'title'      => $a->title,
            'body'       => $a->body,
            'status'     => $a->status,
            'author'     => $a->user->name,
            'created_at' => $a->created_at->format('d M Y'),
        ]);

        return response()->json(['articles' => $articles]);
    }

    // GET /api/admin/articles/pending
    public function pending()
    {
        $articles = Article::with('user:id,name')->where('status', 'pending')->latest()->get();
        return response()->json(['pending_articles' => $articles]);
    }

    // POST /api/admin/articles/{id}/approve
    public function approve($id)
    {
        $article = Article::find($id);
        if (!$article) return response()->json(['message' => 'Article not found'], 404);

        $article->update(['status' => 'approved']);
        return response()->json(['message' => 'Article approved', 'article' => $article]);
    }

    // POST /api/admin/articles/{id}/reject
    public function reject($id)
    {
        $article = Article::find($id);
        if (!$article) return response()->json(['message' => 'Article not found'], 404);

        $article->update(['status' => 'rejected']);
        return response()->json(['message' => 'Article rejected', 'article' => $article]);
    }

    // DELETE /api/admin/articles/{id}
    public function destroy($id)
    {
        $article = Article::find($id);
        if (!$article) return response()->json(['message' => 'Article not found'], 404);

        $article->delete();
        return response()->json(['message' => 'Article deleted']);
    }
}

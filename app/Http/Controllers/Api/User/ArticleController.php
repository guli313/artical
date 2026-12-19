<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // GET /api/user/articles
    public function index(Request $request)
    {
        $articles = $request->user()->articles()->latest()->get();

        return response()->json([
            'articles' => $articles->map(fn($a) => [
                'id'         => $a->id,
                'title'      => $a->title,
                'body'       => $a->body,
                'status'     => $a->status,
                'created_at' => $a->created_at->format('d M Y'),
            ])
        ]);
    }

    // POST /api/user/articles
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        $article = $request->user()->articles()->create([
            'title'  => $request->title,
            'body'   => $request->body,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Article submitted for approval',
            'article' => [
                'id'     => $article->id,
                'title'  => $article->title,
                'status' => $article->status,
            ],
        ], 201);
    }

    // GET /api/user/articles/{id}
    public function show(Request $request, $id)
    {
        $article = Article::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$article) {
            return response()->json(['message' => 'Article not found'], 404);
        }

        return response()->json(['article' => $article]);
    }

    // PUT /api/user/articles/{id}
    public function update(Request $request, $id)
    {
        $article = Article::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$article) {
            return response()->json(['message' => 'Article not found'], 404);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        $article->update([
            'title'  => $request->title,
            'body'   => $request->body,
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Article updated and re-submitted', 'article' => $article]);
    }

    // DELETE /api/user/articles/{id}
    public function destroy(Request $request, $id)
    {
        $article = Article::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$article) {
            return response()->json(['message' => 'Article not found'], 404);
        }

        $article->delete();
        return response()->json(['message' => 'Article deleted']);
    }
}

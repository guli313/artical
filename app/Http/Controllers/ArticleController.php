<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $articles = auth()->user()->articles()->latest()->get();
        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        auth()->user()->articles()->create([
            'title'  => $request->title,
            'body'   => $request->body,
            'status' => 'pending', // always pending until admin approves
        ]);

        return redirect()->route('articles.index')->with('success', 'Article submitted for approval!');
    }

    public function show($id)
    {
        $article = Article::findOrFail($id);
        return view('articles.show', compact('article'));
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);
        if ($article->user_id !== auth()->id()) {
            return redirect()->route('articles.index');
        }
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        if ($article->user_id !== auth()->id()) {
            return redirect()->route('articles.index');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        $article->update([
            'title'  => $request->title,
            'body'   => $request->body,
            'status' => 'pending', // re-submit for approval after edit
        ]);

        return redirect()->route('articles.index')->with('success', 'Article updated and re-submitted for approval!');
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        if ($article->user_id !== auth()->id()) {
            return redirect()->route('articles.index');
        }
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Article deleted!');
    }
}

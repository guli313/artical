<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');
    }

    // Users dashboard
    public function dashboard()
    {
        $users = User::where('id', '!=', auth()->id())->get();
        return view('admin.dashboard', compact('users'));
    }

    // Articles pending approval
    public function articles()
    {
        $pending  = Article::where('status', 'pending')->with('user')->latest()->get();
        $approved = Article::where('status', 'approved')->with('user')->latest()->get();
        $rejected = Article::where('status', 'rejected')->with('user')->latest()->get();
        return view('admin.articles', compact('pending', 'approved', 'rejected'));
    }

    // Approve article
    public function approveArticle($id)
    {
        Article::findOrFail($id)->update(['status' => 'approved']);
        return redirect()->route('admin.articles')->with('success', 'Article approved!');
    }

    // Reject article
    public function rejectArticle($id)
    {
        Article::findOrFail($id)->update(['status' => 'rejected']);
        return redirect()->route('admin.articles')->with('success', 'Article rejected!');
    }

    // User CRUD
    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,user',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'User created!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required|in:admin,user',
        ]);

        $data = ['name' => $request->name, 'email' => $request->email, 'role' => $request->role];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);
        return redirect()->route('admin.dashboard')->with('success', 'User updated!');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.dashboard')->with('success', 'User deleted!');
    }
}

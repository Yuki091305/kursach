<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Hashtag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Главная страница админки
    public function dashboard()
    {
        $usersCount = User::count();
        $postsCount = Post::count();
        $commentsCount = Comment::count();
        $hashtagsCount = Hashtag::count();

        return view('admin.dashboard', compact('usersCount', 'postsCount', 'commentsCount', 'hashtagsCount'));
    }

    // ===== ПОЛЬЗОВАТЕЛИ =====
    public function users()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function deleteUser(User $user)
    {
        if ($user->is_admin) {
            return back()->with('error', 'Нельзя удалить администратора');
        }
        $user->delete();
        return back()->with('success', 'Пользователь удалён');
    }

    // ===== ПОСТЫ =====
    public function posts()
    {
        $posts = Post::with('user')->latest()->paginate(20);
        return view('admin.posts', compact('posts'));
    }

    public function deletePost(Post $post)
    {
        if ($post->image) {
            \Storage::disk('public')->delete('posts/' . $post->image);
        }
        $post->delete();
        return back()->with('success', 'Пост удалён');
    }

    // ===== КОММЕНТАРИИ =====
    public function comments()
    {
        $comments = Comment::with('user', 'post')->latest()->paginate(20);
        return view('admin.comments', compact('comments'));
    }

    public function deleteComment(Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Комментарий удалён');
    }

    // ===== ХЭШТЕГИ =====
    public function hashtags()
    {
        $hashtags = Hashtag::withCount('posts')->orderBy('name')->paginate(20);
        return view('admin.hashtags', compact('hashtags'));
    }

    public function storeHashtag(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50|unique:hashtags,name',
        ], [
            'name.unique' => 'Такой хэштег уже существует.',
        ]);

        $name = ltrim(trim($request->name), '#');
        Hashtag::create(['name' => $name]);

        return back()->with('success', 'Хэштег #' . $name . ' добавлен');
    }

    public function destroyHashtag(Hashtag $hashtag)
    {
        $hashtag->delete();
        return back()->with('success', 'Хэштег удалён');
    }
}

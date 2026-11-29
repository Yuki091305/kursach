<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $usersCount = User::count();
        $postsCount = Post::count();
        $users = User::latest()->take(10)->get();

        return view('admin.dashboard', compact('usersCount', 'postsCount', 'users'));
    }

    public function deleteUser(User $user)
    {
        if ($user->is_admin) {
            return back()->with('error', 'Нельзя удалить администратора');
        }
        $user->delete();
        return back()->with('success', 'Пользователь удалён');
    }

    public function deletePost(Post $post)
    {
        $post->delete();
        return back()->with('success', 'Пост удалён');
    }
}

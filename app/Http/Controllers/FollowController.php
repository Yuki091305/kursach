<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowController extends Controller
{
    // Подписаться/отписаться
    public function toggle(User $user)
    {
        $currentUser = Auth::user();

        // Нельзя подписаться на себя
        if ($currentUser->id === $user->id) {
            return back()->with('error', 'Нельзя подписаться на себя');
        }

        // Проверяем, подписан ли уже
        if ($currentUser->following()->where('user_id', $user->id)->exists()) {
            // Отписываемся
            $currentUser->following()->detach($user->id);
            $followed = false;
        } else {
            // Подписываемся
            $currentUser->following()->attach($user->id);
            $followed = true;
        }

        return response()->json([
            'followed' => $followed,
            'count' => $user->followers()->count(),
        ]);
    }

    // Показать профиль другого пользователя
    public function show(User $user)
    {
        $currentUser = Auth::user();
        $isFollowing = $currentUser->following()->where('user_id', $user->id)->exists();
        $postsCount = $user->posts()->count();
        $followersCount = $user->followers()->count();
        $followingCount = $user->following()->count();

        return view('profile-other', compact('user', 'isFollowing', 'postsCount', 'followersCount', 'followingCount'));
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Post;
use App\Models\Hashtag;

class PostController extends Controller
{
    // Страница создания поста
    public function create()
    {
        $hashtags = Hashtag::orderBy('name')->get();
        return view('create-post', compact('hashtags'));
    }

    // Сохранить пост
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'nullable|max:5000',
            'image' => 'nullable|image|max:5120',
            'hashtags' => 'required|array|min:1',
            'hashtags.*' => 'exists:hashtags,id',
        ], [
            'hashtags.required' => 'Выберите хотя бы один хэштег.',
            'hashtags.min' => 'Выберите хотя бы один хэштег.',
            'hashtags.*.exists' => 'Выбранный хэштег не существует.',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('posts', 'public');
        }

        $post = Post::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath ? basename($imagePath) : null,
        ]);

        // Сохраняем хэштеги (массив ID из чекбоксов)
        $this->saveHashtags($post, $request->hashtags);

        return redirect('/profile')->with('success', 'Пост опубликован!');
    }

    // Лента сообщества с поиском по хэштегам
    public function community(Request $request)
    {
        $query = Post::with('user', 'likes', 'hashtags');

        // Поиск по хэштегу
        if ($request->filled('hashtag')) {
            $hashtagName = ltrim($request->hashtag, '#');
            $query->whereHas('hashtags', function ($q) use ($hashtagName) {
                $q->where('name', 'like', '%' . $hashtagName . '%');
            });
        }

        // Вкладка "Подписки" — показываем только посты от пользователей, на которых подписан текущий пользователь
        if ($request->tab === 'following') {
            $followingIds = Auth::user()->following()->pluck('user_id');
            $query->whereIn('user_id', $followingIds);
        }

        $posts = $query->latest()->paginate(10);
        $searchHashtag = $request->hashtag;

        return view('community', compact('posts', 'searchHashtag'));
    }

    // Удалить пост (только автор)
    public function destroy(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403, 'Это не ваш пост');
        }

        if ($post->image) {
            Storage::disk('public')->delete('posts/' . $post->image);
        }

        $post->delete();

        return redirect('/profile')->with('success', 'Пост удалён');
    }

    // Показать форму редактирования
    public function edit(Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403, 'Это не ваш пост');
        }

        $hashtags = Hashtag::orderBy('name')->get();
        $postHashtags = $post->hashtags->pluck('id')->toArray();

        return view('edit-post', compact('post', 'hashtags', 'postHashtags'));
    }

    // Сохранить изменения
    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== Auth::id()) {
            abort(403, 'Это не ваш пост');
        }

        $request->validate([
            'title' => 'required|max:255',
            'content' => 'nullable|max:5000',
            'image' => 'nullable|image|max:5120',
            'hashtags' => 'required|array|min:1',
            'hashtags.*' => 'exists:hashtags,id',
        ], [
            'hashtags.required' => 'Выберите хотя бы один хэштег.',
            'hashtags.min' => 'Выберите хотя бы один хэштег.',
            'hashtags.*.exists' => 'Выбранный хэштег не существует.',
        ]);

        // Если загружено новое изображение — удаляем старое
        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete('posts/' . $post->image);
            }
            $imagePath = $request->file('image')->store('posts', 'public');
            $post->image = basename($imagePath);
        }

        $post->title = $request->title;
        $post->content = $request->content;
        $post->is_edited = true;
        $post->save();

        // Обновляем хэштеги
        $this->saveHashtags($post, $request->hashtags);

        return redirect('/profile')->with('success', 'Пост обновлён');
    }

    // Вспомогательный метод для сохранения хэштегов
    private function saveHashtags(Post $post, array $hashtagIds)
    {
        $post->hashtags()->sync($hashtagIds);
    }
}

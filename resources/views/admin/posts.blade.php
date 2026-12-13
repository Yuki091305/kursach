@extends('layouts.admin')

@section('title', 'Посты — Админ-панель')

@section('content')

    <div class="admin-page-header">
        <h1 class="admin-page-title">Посты</h1>
    </div>

    @if (session('success'))
        <div class="admin-message admin-message-success">{{ session('success') }}</div>
    @endif

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Автор</th>
                <th>Заголовок</th>
                <th>Изображение</th>
                <th>Лайки</th>
                <th>Комментарии</th>
                <th>Дата создания</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td>{{ $post->id }}</td>
                    <td>{{ $post->user->username }}</td>
                    <td>{{ Str::limit($post->title, 30) }}</td>
                    <td>
                        @if ($post->image)
                            <img src="/storage/posts/{{ $post->image }}" alt="Изображение" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                        @else
                            <span style="color: #888;">—</span>
                        @endif
                    </td>
                    <td>{{ $post->likes_count }}</td>
                    <td>{{ $post->comments_count }}</td>
                    <td>{{ $post->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <div class="actions-cell">
                            <form method="POST" action="/admin/post/{{ $post->id }}" onsubmit="return confirm('Удалить пост?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon btn-icon-delete" title="Удалить">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="admin-empty">
                        <div class="admin-empty-icon">📝</div>
                        <div class="admin-empty-text">Постов пока нет</div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $posts->links() }}

@endsection

@extends('layouts.admin')

@section('title', 'Комментарии — Админ-панель')

@section('content')

    <div class="admin-page-header">
        <h1 class="admin-page-title">Комментарии</h1>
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
                <th>Пост</th>
                <th>Комментарий</th>
                <th>Дата</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($comments as $comment)
                <tr>
                    <td>{{ $comment->id }}</td>
                    <td>{{ $comment->user->username }}</td>
                    <td>
                        <a href="/post/{{ $comment->post_id }}" style="color: #5C6B9E;">
                            {{ Str::limit($comment->post->title ?? 'Пост #' . $comment->post_id, 20) }}
                        </a>
                    </td>
                    <td>{{ Str::limit($comment->content, 50) }}</td>
                    <td>{{ $comment->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <div class="actions-cell">
                            <form method="POST" action="/admin/comment/{{ $comment->id }}" onsubmit="return confirm('Удалить комментарий?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon btn-icon-delete" title="Удалить">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="admin-empty">
                        <div class="admin-empty-icon">💬</div>
                        <div class="admin-empty-text">Комментариев пока нет</div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $comments->links() }}

@endsection

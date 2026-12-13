@extends('layouts.admin')

@section('title', 'Хэштеги — Админ-панель')

@section('content')

    <div class="admin-page-header">
        <h1 class="admin-page-title">Хэштеги</h1>
    </div>

    @if (session('success'))
        <div class="admin-message admin-message-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="admin-message admin-message-error">{{ $errors->first() }}</div>
    @endif

    <!-- Форма добавления -->
    <div class="admin-form">
        <form method="POST" action="/admin/hashtag">
            @csrf
            <div class="admin-form-row">
                <label>Новый хэштег</label>
                <div style="display: flex; gap: 12px;">
                    <input type="text" name="name" placeholder="Например: ангелы" required style="flex: 1;">
                    <button type="submit" class="btn-admin btn-admin-primary">Добавить</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Таблица хэштегов -->
    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Название</th>
                <th>Количество постов</th>
                <th>Дата создания</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($hashtags as $hashtag)
                <tr>
                    <td>{{ $hashtag->id }}</td>
                    <td><strong style="color: #5C6B9E;">#{{ $hashtag->name }}</strong></td>
                    <td>{{ $hashtag->posts_count }} постов</td>
                    <td>{{ $hashtag->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <div class="actions-cell">
                            <form method="POST" action="/admin/hashtag/{{ $hashtag->id }}" onsubmit="return confirm('Удалить хэштег? Он будет удалён из всех постов.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon btn-icon-delete" title="Удалить">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="admin-empty">
                        <div class="admin-empty-icon">#️⃣</div>
                        <div class="admin-empty-text">Хэштегов пока нет</div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $hashtags->links() }}

@endsection

@extends('layouts.admin')

@section('title', 'Пользователи — Админ-панель')

@section('content')

    <div class="admin-page-header">
        <h1 class="admin-page-title">Пользователи</h1>
    </div>

    @if (session('success'))
        <div class="admin-message admin-message-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="admin-message admin-message-error">{{ session('error') }}</div>
    @endif

    <div class="admin-table-wrapper">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Аватар</th>
                <th>Имя</th>
                <th>Никнейм</th>
                <th>Email</th>
                <th>Роль</th>
                <th>Дата регистрации</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>
                        @if ($user->avatar)
                            <img src="/storage/avatars/{{ $user->avatar }}" alt="Аватар" class="avatar-cell">
                        @else
                            <div class="avatar-cell" style="background-color: #DDE0EC;"></div>
                        @endif
                    </td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        @if ($user->is_admin)
                            <span class="admin-badge">Админ</span>
                        @else
                            <span style="color: #888;">Пользователь</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <div class="actions-cell">
                            @if (!$user->is_admin)
                                <form method="POST" action="/admin/user/{{ $user->id }}" onsubmit="return confirm('Удалить пользователя?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon btn-icon-delete" title="Удалить">🗑</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="admin-empty">
                        <div class="admin-empty-icon">👥</div>
                        <div class="admin-empty-text">Пользователей пока нет</div>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}

@endsection

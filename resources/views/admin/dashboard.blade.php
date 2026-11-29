@extends('layouts.community')

@section('title', 'Админ-панель — Coelesti')

@section('content')

    <main class="admin-page">
        <h1 class="section-title">Админ-панель</h1>

        @if (session('success'))
            <div class="admin-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="admin-error">{{ session('error') }}</div>
        @endif

        <div class="admin-stats">
            <div class="stat-card">
                <h3>Пользователей</h3>
                <p>{{ $usersCount }}</p>
            </div>
            <div class="stat-card">
                <h3>Постов</h3>
                <p>{{ $postsCount }}</p>
            </div>
        </div>

        <h2 class="section-title">Последние пользователи</h2>
        <div class="admin-users">
            @foreach ($users as $user)
                <div class="admin-user-row">
                    <span>{{ $user->username }} ({{ $user->email }})</span>
                    @if (!$user->is_admin)
                        <form method="POST" action="/admin/user/{{ $user->id }}" onsubmit="return confirm('Удалить пользователя?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Удалить</button>
                        </form>
                    @else
                        <span class="admin-badge">Админ</span>
                    @endif
                </div>
            @endforeach
        </div>
    </main>

@endsection

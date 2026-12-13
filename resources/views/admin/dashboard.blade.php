@extends('layouts.admin')

@section('title', 'Главная — Админ-панель')

@section('content')

    <h1 class="admin-page-title">Главная</h1>

    <div class="admin-stats-grid">
        <div class="admin-stat-card">
            <div class="admin-stat-icon">👥</div>
            <div class="admin-stat-info">
                <h3>Пользователей</h3>
                <p>{{ $usersCount }}</p>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon">📝</div>
            <div class="admin-stat-info">
                <h3>Постов</h3>
                <p>{{ $postsCount }}</p>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon">💬</div>
            <div class="admin-stat-info">
                <h3>Комментариев</h3>
                <p>{{ $commentsCount }}</p>
            </div>
        </div>
        <div class="admin-stat-card">
            <div class="admin-stat-icon">#️⃣</div>
            <div class="admin-stat-info">
                <h3>Хэштегов</h3>
                <p>{{ $hashtagsCount }}</p>
            </div>
        </div>
    </div>

@endsection

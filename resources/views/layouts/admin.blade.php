<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Админ-панель — Coelesti')</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/admin.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<div class="admin-layout">
    <!-- Боковое меню -->
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <a href="/" class="admin-logo-link">COELESLI</a>
            <span class="admin-badge">Админ</span>
        </div>

        <nav class="admin-nav">
            <a href="/admin" class="admin-nav-item {{ request()->is('admin') ? 'active' : '' }}">
                <span class="admin-nav-icon">📊</span>
                <span>Главная</span>
            </a>
            <a href="/admin/users" class="admin-nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
                <span class="admin-nav-icon">👥</span>
                <span>Пользователи</span>
            </a>
            <a href="/admin/posts" class="admin-nav-item {{ request()->is('admin/posts*') ? 'active' : '' }}">
                <span class="admin-nav-icon">📝</span>
                <span>Посты</span>
            </a>
            <a href="/admin/comments" class="admin-nav-item {{ request()->is('admin/comments*') ? 'active' : '' }}">
                <span class="admin-nav-icon">💬</span>
                <span>Комментарии</span>
            </a>
            <a href="/admin/hashtags" class="admin-nav-item {{ request()->is('admin/hashtags*') ? 'active' : '' }}">
                <span class="admin-nav-icon">#️⃣</span>
                <span>Хэштеги</span>
            </a>
        </nav>

        <div class="admin-sidebar-footer">
            <a href="/" class="admin-back-link">← Вернуться на сайт</a>
        </div>
    </aside>

    <!-- Основной контент -->
    <main class="admin-main">
        @yield('content')
    </main>
</div>

</body>
</html>

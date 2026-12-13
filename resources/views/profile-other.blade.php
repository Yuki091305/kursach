@extends('layouts.community')

@section('title', '{{ $user->name }} — Coelesti')

@section('content')

    <main class="profile-page">
        <!-- Обложка -->
        @if ($user->cover && $user->is_subscribed)
            <div class="profile-cover" style="background-image: url('/storage/covers/{{ $user->cover }}');"></div>
        @else
            <div class="profile-cover default-cover"></div>
        @endif

        <!-- Аватар и информация -->
        <div class="profile-info">
            <div class="profile-avatar">
                @if ($user->avatar)
                    <img src="/storage/avatars/{{ $user->avatar }}" alt="Аватар">
                @else
                    <svg viewBox="0 0 24 24" fill="white"><path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/></svg>
                @endif
            </div>

            <div class="profile-details">
                <h1 class="profile-name">{{ $user->name }}</h1>
                <p class="profile-username">{{ '@' . $user->username }}</p>

                <div class="profile-stats">
                    <span><strong>{{ $followersCount }}</strong> подписчиков</span>
                    <span>•</span>
                    <span><strong>{{ $followingCount }}</strong> подписок</span>
                    <span>•</span>
                    <span><strong>{{ $postsCount }}</strong> постов</span>
                </div>

                <div class="profile-actions">
                    <button class="btn-follow {{ $isFollowing ? 'following' : '' }}" data-user="{{ $user->id }}">
                        {{ $isFollowing ? 'Отписаться' : 'Подписаться' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Описание -->
        <div class="profile-bio">
            @if ($user->bio)
                <p>{{ $user->bio }}</p>
            @else
                <p class="bio-placeholder">Пространство для описания</p>
            @endif
        </div>

        <!-- Посты пользователя -->
        <h2 class="profile-section-title">Посты {{ $user->name }}</h2>
        <div class="posts-container">
            @forelse ($user->posts()->latest()->get() as $post)
                <article class="post-card profile-post">
                    <div class="post-header">
                        <div class="post-avatar">
                            @if ($user->avatar)
                                <img src="/storage/avatars/{{ $user->avatar }}" alt="Аватар">
                            @else
                                <div class="avatar-placeholder"></div>
                            @endif
                        </div>
                        <div class="post-meta">
                            <span class="post-author">{{ $user->username }}</span>
                            <span class="post-time">• {{ $post->created_at_human }} назад</span>
                            @if ($post->is_edited)
                                <span class="edited-badge">ред.</span>
                            @endif
                        </div>
                    </div>

                    @if ($post->content)
                        <p class="post-content">{{ $post->content }}</p>
                    @endif

                    @if ($post->image)
                        <img src="/storage/posts/{{ $post->image }}" alt="Изображение" class="post-image">
                    @endif

                    @if ($post->hashtags->count() > 0)
                        <div class="post-hashtags">
                            @foreach ($post->hashtags as $hashtag)
                                <a href="/community?hashtag={{ $hashtag->name }}" class="hashtag-link">#{{ $hashtag->name }}</a>
                            @endforeach
                        </div>
                    @endif

                    <div class="post-actions">
                        <button class="action-btn like-btn {{ $post->likes->contains(auth()->id()) ? 'liked' : '' }}"
                                data-post="{{ $post->id }}" title="Лайк">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            <span class="like-count">{{ $post->likes_count }}</span>
                        </button>
                        <button class="action-btn" title="Комментарий">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.99 4c0-1.1-.89-2-1.99-2H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h14l4 4-.01-18zM18 14H6v-2h12v2zm0-3H6V9h12v2zm0-3H6V6h12v2z"/></svg>
                            <span>{{ $post->comments_count }}</span>
                        </button>
                    </div>
                </article>
            @empty
                <p class="no-posts">У пользователя пока нет постов</p>
            @endforelse
        </div>
    </main>

    <script>
        // Подписка/отписка
        document.querySelectorAll('.btn-follow').forEach(btn => {
            btn.addEventListener('click', function () {
                const userId = this.dataset.user;
                fetch(`/user/${userId}/follow`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.followed) {
                            this.textContent = 'Отписаться';
                            this.classList.add('following');
                        } else {
                            this.textContent = 'Подписаться';
                            this.classList.remove('following');
                        }
                    });
            });
        });

        // Лайки
        document.querySelectorAll('.like-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const postId = this.dataset.post;
                fetch(`/post/${postId}/like`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                    .then(r => r.json())
                    .then(data => {
                        this.querySelector('.like-count').textContent = data.count;
                        this.classList.toggle('liked', data.liked);
                    });
            });
        });
    </script>

@endsection

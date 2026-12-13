@extends('layouts.community')

@section('title', 'Редактировать пост — Coelesti')

@section('content')

    <main class="create-post-page">
        <div class="create-post-card">
            <h1 class="create-post-title">Редактировать пост</h1>

            @if ($errors->any())
                <div class="form-errors">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/post/{{ $post->id }}" enctype="multipart/form-data" class="create-post-form">
                @csrf
                @method('PUT')

                <!-- Текущее изображение -->
                @if ($post->image)
                    <div class="current-image">
                        <p>Текущее изображение:</p>
                        <img src="/storage/posts/{{ $post->image }}" alt="Текущее изображение" style="max-width:100%; border-radius:12px; margin-bottom:15px;">
                    </div>
                @endif

                <!-- Область для картинки -->
                <div class="image-upload-area" id="imageUploadArea">
                    <div id="uploadPlaceholder">
                        <label class="upload-btn" for="imageInput">Заменить изображение</label>
                        <input type="file" name="image" id="imageInput" accept="image/*" style="display:none;" onchange="previewImage(this)">
                    </div>
                    <img id="imagePreview" style="display:none; max-width:100%; border-radius:12px;">
                </div>

                <!-- Текстовое поле -->
                <textarea name="content" class="post-textarea" placeholder="Текстовое поле" required>{{ old('content', $post->content) }}</textarea>

                <!-- Хэштеги -->
                <div class="hashtags-select">
                    <label class="hashtags-label">Выберите хэштеги (минимум один):</label>
                    <div class="hashtags-list">
                        @forelse ($hashtags as $hashtag)
                            <label class="hashtag-checkbox">
                                <input type="checkbox" name="hashtags[]" value="{{ $hashtag->id }}"
                                    {{ in_array($hashtag->id, old('hashtags', $postHashtags)) ? 'checked' : '' }}>
                                <span>#{{ $hashtag->name }}</span>
                            </label>
                        @empty
                            <p class="no-hashtags">Хэштеги ещё не созданы администратором.</p>
                        @endforelse
                    </div>
                </div>

                <input type="text" name="title" value="{{ old('title', $post->title) }}" style="display:none;">
                <input type="text" name="title" value="{{ old('title', $post->title) }}" style="display:none;">

                <div class="create-post-actions">
                    <a href="/profile" class="btn-cancel">Отменить</a>
                    <button type="submit" class="btn-publish">Сохранить изменения</button>
                </div>
            </form>
        </div>
    </main>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('imagePreview');
                    const placeholder = document.getElementById('uploadPlaceholder');
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

@endsection

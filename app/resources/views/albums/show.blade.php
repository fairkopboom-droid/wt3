<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>{{ $album->title }}</title>
    @vite(['resources/scss/styles.scss', 'resources/js/app.js'])
</head>
<body>
<div class="container my-5">
    <a href="{{ route('albums.index') }}" class="btn btn-secondary mb-3">← Назад</a>
    <div class="card album-card">
        <div class="row g-0">
            <div class="col-md-4">
            @if($album->cover_image)
                <img src="{{ Str::startsWith($album->cover_image, 'http') ? $album->cover_image : Storage::url($album->cover_image) }}" class="img-fluid rounded-start" alt="{{ $album->title }}">
            @endif
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h1 class="card-title">{{ $album->title }}</h1>
                    <p class="artist">{{ $album->artist }}</p>
                    <p><strong>{{ $album->label }}</strong></p>

                    @if($album->release_date)
                        <p><strong>Дата релиза:</strong> {{ $album->release_date->format('d.m.Y') }}</p>
                    @endif

                    <p>{{ $album->full_description }}</p>

                    @if($album->tracks_array)
                        <h5>Треки:</h5>
                        <ul class="tracklist">
                            @foreach($album->tracks_array as $track)
                                <li>{{ $track }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @can('update', $album)
                        <a href="{{ route('albums.edit', $album) }}" class="btn btn-primary mt-3">Редактировать</a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    <div class="mt-5">
        <h3 class="mb-4">Комментарии</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @forelse($album->comments as $comment)
            @php
                // Проверка, является ли автор комментария другом текущего пользователя
                $isFriend = auth()->check() && auth()->user()->friends->contains($comment->user_id);
            @endphp
            
            <div class="card mb-3" style="border-left: 5px solid {{ $isFriend ? '#22c55e' : '#e5e7eb' }};">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <strong>
                            {{ $comment->user->name }}
                            @if($isFriend)
                                <span class="badge bg-success ms-2">Друг</span>
                            @endif
                        </strong>
                        <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                    </div>
                    <p class="mt-2 mb-0">{{ $comment->text }}</p>
                </div>
            </div>
        @empty
            <p class="text-muted">Пока нет комментариев. Будьте первым!</p>
        @endforelse

        @auth
            <form action="{{ route('comments.store', $album) }}" method="POST" class="mt-4">
                @csrf
                <div class="mb-3">
                    <textarea name="text" class="form-control" rows="3" placeholder="Написать комментарий..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Отправить</button>
            </form>
        @endauth
    </div>

</div>
</body>
</html>
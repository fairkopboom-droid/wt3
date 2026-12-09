<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Пользователи</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="padding: 20px; font-family: sans-serif; background-color: #f3f4f6;">
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 style="font-size: 24px; font-weight: bold; margin: 0;">Список пользователей</h1>
            <a href="{{ route('albums.index') }}" style="color: #3b82f6; text-decoration: underline;">← Назад к альбомам</a>
        </div>

        @foreach($users as $user)
            <div style="background: white; padding: 15px; margin-bottom: 10px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h5 style="margin: 0; font-size: 18px;">
                        {{ $user->name }}
                        @if($user->is_admin) 
                            <span style="background: #ef4444; color: white; padding: 2px 6px; border-radius: 4px; font-size: 12px; margin-left: 5px;">Админ</span> 
                        @endif
                    </h5>
                    <p style="margin: 5px 0 0 0; color: gray; font-size: 14px;">{{ $user->email }}</p>
                </div>
                <a href="{{ route('users.albums', $user->name) }}" style="background: #3b82f6; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none; font-size: 14px;">
                    Альбомы
                </a>
            </div>
        @endforeach
    </div>
</body>
</html>
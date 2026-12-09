<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Друзья</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100" style="padding: 20px; font-family: sans-serif;">

    <div style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h1 style="font-size: 24px; font-weight: bold; margin: 0;">Пользователи</h1>
            <a href="{{ route('albums.index') }}" style="color: blue; text-decoration: underline;">← Назад к альбомам</a>
        </div>

        @if(session('success'))
            <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                {{ session('success') }}
            </div>
        @endif

        @foreach($users as $user)
            <div style="background: white; padding: 15px; margin-bottom: 10px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h5 style="margin: 0; font-size: 18px;">{{ $user->name }}</h5>
                </div>
                
                <div>
                    @if(auth()->user()->friends->contains($user))
                        <form action="{{ route('friends.destroy', $user) }}" method="POST" style="display:inline;">
                            @csrf 
                            @method('DELETE')
                            <button style="background: #ef4444; color: white; padding: 8px 12px; border-radius: 5px; border: none; cursor: pointer;">Удалить из друзей</button>
                        </form>
                    @else
                        <form action="{{ route('friends.store', $user) }}" method="POST" style="display:inline;">
                            @csrf
                            <button style="background: #22c55e; color: white; padding: 8px 12px; border-radius: 5px; border: none; cursor: pointer;">Добавить в друзья</button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

</body>
</html>
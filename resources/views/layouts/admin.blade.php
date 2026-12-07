<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Kinotower Admin')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font: 15px Arial, sans-serif; color: #172033; background: #f3f5f9; }
        header { background: #172033; color: white; padding: 16px 24px; display:flex;
            justify-content:space-between; align-items:center; }
        nav { background:#fff; padding:12px 24px; display:flex; gap:16px; flex-wrap:wrap;
            border-bottom:1px solid #ddd; }
        a { color:#5b45c6; text-decoration:none; }
        main { max-width:1200px; margin:24px auto; padding:0 18px; }
        .card { background:white; border:1px solid #e2e6ed; border-radius:8px; padding:20px; margin-bottom:18px; }
        table { width:100%; border-collapse:collapse; background:white; }
        th, td { padding:10px; text-align:left; border-bottom:1px solid #e6e8ee; vertical-align:top; }
        input, select, textarea { padding:9px; border:1px solid #cbd1dc; border-radius:5px; max-width:100%; }
        label { display:block; margin:12px 0 5px; }
        button, .button { display:inline-block; background:#5b45c6; border:0; color:white;
            padding:9px 13px; border-radius:5px; cursor:pointer; }
        .danger { background:#bd3344; }
        .muted { color:#667085; }
        .success { background:#e6f7ec; padding:12px; margin-bottom:14px; }
        .error, .errors { color:#9d2634; }
        .actions { display:flex; gap:8px; flex-wrap:wrap; align-items:center; }
        form.inline { display:inline; }
        .pagination { margin:18px 0; }
        .pagination a, .pagination span { margin-right:10px; }
    </style>
</head>
<body>
<header>
    <strong>Kinotower — админ-панель</strong>
    <span>{{ auth('admin')->user()->name }}</span>
</header>

<nav>
    <a href="{{ route('admin.dashboard') }}">Главная</a>
    <a href="{{ route('admin.countries.index') }}">Страны</a>
    <a href="{{ route('admin.categories.index') }}">Жанры</a>
    <a href="{{ route('admin.films.index') }}">Фильмы</a>
    <a href="{{ route('admin.users.index') }}">Пользователи</a>
    <a href="{{ route('admin.reviews.index') }}">Отзывы</a>
    <a href="{{ route('admin.ratings.index') }}">Оценки</a>
    <form class="inline" method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit">Выйти</button>
    </form>
</nav>

<main>
    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="errors">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
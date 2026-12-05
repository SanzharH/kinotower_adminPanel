<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход — Kinotower</title>
    <style>
        body { font: 16px Arial, sans-serif; background: #111827; color: #f9fafb;
            min-height: 100vh; display: grid; place-items: center; margin: 0; }
        .card { background: #1f2937; padding: 32px; border-radius: 12px; width: min(360px, 85vw); }
        label { display: block; margin: 16px 0 6px; }
        input { box-sizing: border-box; width: 100%; padding: 11px; border-radius: 6px; border: 1px solid #4b5563; }
        button { margin-top: 20px; width: 100%; padding: 12px; background: #7c3aed;
            color: white; border: 0; border-radius: 6px; cursor: pointer; }
        .error { color: #fca5a5; }
    </style>
</head>
<body>
    <main class="card">
        <h1>Kinotower</h1>
        <p>Вход в админ-панель</p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" name="email" type="email"
                   value="{{ old('email') }}" required autofocus>

            <label for="password">Пароль</label>
            <input id="password" name="password" type="password" required>

            <button type="submit">Войти</button>
        </form>
    </main>
</body>
</html>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Админ-панель — Kinotower</title>
    <style>
        body { font: 16px Arial, sans-serif; background: #f3f4f6; color: #111827; margin: 0; }
        header { background: #111827; color: white; padding: 18px 28px; }
        main { padding: 28px; }
        .panel { background: white; padding: 24px; border-radius: 10px; }
        button { padding: 10px 16px; background: #7c3aed; color: white;
            border: 0; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
    <header>
        <strong>Kinotower — админ-панель</strong>
    </header>

    <main>
        <section class="panel">
            <h1>Главная</h1>
            <p>Вы вошли как {{ auth('admin')->user()->name }}.</p>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">Выйти</button>
            </form>
        </section>
    </main>
</body>
</html>
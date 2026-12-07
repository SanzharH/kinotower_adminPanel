@extends('layouts.admin')
@section('title', 'Фильмы')

@section('content')
<section class="card">
    <div class="actions">
        <h1>Фильмы</h1>
        <a class="button" href="{{ route('admin.films.create') }}">Добавить фильм</a>
    </div>

    <form method="GET" class="actions">
        <select name="country_id">
            <option value="">Все страны</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>
                    {{ $country->name }}
                </option>
            @endforeach
        </select>
        <select name="category_id">
            <option value="">Все жанры</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button>Фильтровать</button>
        <a href="{{ route('admin.films.index') }}">Сбросить</a>
    </form>

    <table>
        <thead><tr><th>Название</th><th>Страна</th><th>Год</th><th>Жанры</th><th>Действия</th></tr></thead>
        <tbody>
        @forelse ($films as $film)
            <tr>
                <td>{{ $film->name }}</td>
                <td>{{ $film->country->name }}</td>
                <td>{{ $film->year_of_issue }}</td>
                <td>{{ $film->categories->pluck('name')->join(', ') }}</td>
                <td class="actions">
                    <a href="{{ route('admin.films.show', $film) }}">Детали</a>
                    <a href="{{ route('admin.films.edit', $film) }}">Изменить</a>
                    <a href="{{ route('admin.films.categories.index', $film) }}">Жанры</a>
                    <form class="inline" method="POST" action="{{ route('admin.films.destroy', $film) }}">
                        @csrf @method('DELETE')
                        <button class="danger" onclick="return confirm('Удалить фильм?')">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Фильмов пока нет.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $films->links() }}</div>
</section>
@endsection
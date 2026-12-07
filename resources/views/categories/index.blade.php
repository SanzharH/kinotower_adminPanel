@extends('layouts.admin')
@section('title', 'Жанры')

@section('content')
<section class="card">
    <div class="actions">
        <h1>Жанры</h1>
        <a class="button" href="{{ route('admin.categories.create') }}">Добавить жанр</a>
    </div>

    <table>
        <thead><tr><th>Название</th><th>Родительский жанр</th><th>Фильмов</th><th>Действия</th></tr></thead>
        <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->parent?->name ?? '—' }}</td>
                <td>{{ $category->films_count }}</td>
                <td class="actions">
                    <a href="{{ route('admin.categories.edit', $category) }}">Изменить</a>
                    <form class="inline" method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                        @csrf @method('DELETE')
                        <button class="danger" onclick="return confirm('Удалить жанр?')">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Жанров пока нет.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $categories->links() }}</div>
</section>
@endsection
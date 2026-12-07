@extends('layouts.admin')
@section('title', 'Жанры фильма')

@section('content')
<section class="card">
    <div class="actions">
        <h1>Жанры фильма: {{ $film->name }}</h1>
        <a class="button" href="{{ route('admin.films.categories.create', $film) }}">Добавить жанр</a>
    </div>

    <table>
        <thead><tr><th>Жанр</th><th>Действие</th></tr></thead>
        <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.films.categories.destroy', [$film, $category]) }}">
                        @csrf @method('DELETE')
                        <button class="danger">Убрать</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="2">Жанры не назначены.</td></tr>
        @endforelse
        </tbody>
    </table>
</section>
@endsection
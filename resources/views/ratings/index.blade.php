@extends('layouts.admin')
@section('title', 'Оценки')

@section('content')
<section class="card">
    <h1>Оценки</h1>

    <form method="GET" class="actions">
        <select name="film_id">
            <option value="">Все фильмы</option>
            @foreach ($films as $film)
                <option value="{{ $film->id }}" @selected($selectedFilm == $film->id)>
                    {{ $film->name }}
                </option>
            @endforeach
        </select>
        <button>Показать</button>
        <a href="{{ route('admin.ratings.index') }}">Сбросить</a>
    </form>

    <table>
        <thead><tr><th>Фильм</th><th>Пользователь</th><th>Оценка</th><th>Дата</th><th>Действие</th></tr></thead>
        <tbody>
        @forelse ($ratings as $rating)
            <tr>
                <td>{{ $rating->film->name }}</td>
                <td>{{ $rating->user->fio }}</td>
                <td>{{ $rating->ball }}</td>
                <td>{{ $rating->created_at }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.ratings.destroy', $rating) }}">
                        @csrf @method('DELETE')
                        <button class="danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Оценок нет.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $ratings->links() }}</div>
</section>
@endsection
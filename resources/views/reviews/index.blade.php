@extends('layouts.admin')
@section('title', 'Отзывы')

@section('content')
<section class="card">
    <h1>Отзывы</h1>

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
        <a href="{{ route('admin.reviews.index') }}">Сбросить</a>
    </form>

    <table>
        <thead><tr><th>Фильм</th><th>Пользователь</th><th>Отзыв</th><th>Одобрен</th><th>Действия</th></tr></thead>
        <tbody>
        @forelse ($reviews as $review)
            <tr>
                <td>{{ $review->film->name }}</td>
                <td>{{ $review->user->fio }}</td>
                <td>{{ $review->message }}</td>
                <td>{{ $review->is_approved ? 'Да' : 'Нет' }}</td>
                <td class="actions">
                    @unless ($review->is_approved)
                        <form method="POST" action="{{ route('admin.reviews.approved', $review) }}">
                            @csrf @method('PATCH')
                            <button>Одобрить</button>
                        </form>
                    @endunless
                    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}">
                        @csrf @method('DELETE')
                        <button class="danger">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Отзывов нет.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $reviews->links() }}</div>
</section>
@endsection
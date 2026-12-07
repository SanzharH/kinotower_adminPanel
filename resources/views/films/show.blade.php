@extends('layouts.admin')
@section('title', $film->name)

@section('content')
<section class="card">
    <h1>{{ $film->name }}</h1>
    <p><b>Страна:</b> {{ $film->country->name }}</p>
    <p><b>Год:</b> {{ $film->year_of_issue }}; <b>Длительность:</b> {{ $film->duration }} мин.</p>
    <p><b>Возраст:</b> {{ $film->age }}+</p>
    <p><b>Жанры:</b> {{ $film->categories->pluck('name')->join(', ') }}</p>
    <p><a href="{{ $film->link_video }}" target="_blank">Видео</a>
        @if ($film->link_kinopoisk) · <a href="{{ $film->link_kinopoisk }}" target="_blank">Kinopoisk</a> @endif
    </p>
    <p><a href="{{ route('admin.films.edit', $film) }}">Редактировать</a> ·
       <a href="{{ route('admin.films.categories.index', $film) }}">Управление жанрами</a> ·
       <a href="{{ route('admin.films.index') }}">К списку</a></p>

    <h2>Отзывы ({{ $film->reviews->count() }})</h2>
    @forelse ($film->reviews as $review)
        <p>{{ $review->user->fio }}: {{ $review->message }}</p>
    @empty
        <p>Отзывов нет.</p>
    @endforelse

    <h2>Оценки ({{ $film->ratings->count() }})</h2>
    @forelse ($film->ratings as $rating)
        <p>{{ $rating->user->fio }}: {{ $rating->ball }}</p>
    @empty
        <p>Оценок нет.</p>
    @endforelse
</section>
@endsection
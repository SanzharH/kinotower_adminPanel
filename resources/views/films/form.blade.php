@extends('layouts.admin')
@section('title', $film->exists ? 'Изменить фильм' : 'Новый фильм')

@section('content')
<section class="card">
    <h1>{{ $film->exists ? 'Изменить фильм' : 'Добавить фильм' }}</h1>

    <form method="POST"
          action="{{ $film->exists ? route('admin.films.update', $film) : route('admin.films.store') }}">
        @csrf
        @if ($film->exists) @method('PUT') @endif

        <label>Название</label>
        <input name="name" maxlength="150" required value="{{ old('name', $film->name) }}">

        <label>Страна</label>
        <select name="country_id" required>
            <option value="">Выберите страну</option>
            @foreach ($countries as $country)
                <option value="{{ $country->id }}" @selected(old('country_id', $film->country_id) == $country->id)>
                    {{ $country->name }}
                </option>
            @endforeach
        </select>

        <label>Длительность, минут</label>
        <input type="number" name="duration" min="1" max="65535" required
               value="{{ old('duration', $film->duration) }}">

        <label>Год выпуска</label>
        <input type="number" name="year_of_issue" min="1888" max="2100" required
               value="{{ old('year_of_issue', $film->year_of_issue) }}">

        <label>Возрастное ограничение</label>
        <input type="number" name="age" min="0" max="255" required
               value="{{ old('age', $film->age) }}">

        <label>Ссылка на изображение</label>
        <input type="url" name="link_img" maxlength="255"
               value="{{ old('link_img', $film->link_img) }}">

        <label>Ссылка на Kinopoisk</label>
        <input type="url" name="link_kinopoisk" maxlength="255"
               value="{{ old('link_kinopoisk', $film->link_kinopoisk) }}">

        <label>Ссылка на видео</label>
        <input type="url" name="link_video" maxlength="255" required
               value="{{ old('link_video', $film->link_video) }}">

        <label>Жанры</label>
        @php($selected = old('categories', $film->exists ? $film->categories->pluck('id')->all() : []))
        <select name="categories[]" multiple size="5">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(in_array($category->id, $selected))>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <p><button type="submit">Сохранить</button>
            <a href="{{ route('admin.films.index') }}">Отмена</a></p>
    </form>
</section>
@endsection
@extends('layouts.admin')
@section('title', $category->exists ? 'Изменить жанр' : 'Новый жанр')

@section('content')
<section class="card">
    <h1>{{ $category->exists ? 'Изменить жанр' : 'Добавить жанр' }}</h1>

    <form method="POST"
          action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <label for="name">Название</label>
        <input id="name" name="name" maxlength="150" required
               value="{{ old('name', $category->name) }}">

        <label for="parent_id">Родительский жанр (необязательно)</label>
        <select id="parent_id" name="parent_id">
            <option value="">Нет</option>
            @foreach ($parents as $parent)
                <option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>
                    {{ $parent->name }}
                </option>
            @endforeach
        </select>

        <p><button type="submit">Сохранить</button>
            <a href="{{ route('admin.categories.index') }}">Отмена</a></p>
    </form>
</section>
@endsection
@extends('layouts.admin')
@section('title', 'Добавить жанр фильму')

@section('content')
<section class="card">
    <h1>Добавить жанр к фильму «{{ $film->name }}»</h1>

    @if ($categories->isEmpty())
        <p>Нет свободных жанров для добавления.</p>
    @else
        <form method="POST" action="{{ route('admin.films.categories.store', $film) }}">
            @csrf
            <label>Жанр</label>
            <select name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            <p><button>Добавить</button>
                <a href="{{ route('admin.films.categories.index', $film) }}">Назад</a></p>
        </form>
    @endif
</section>
@endsection
@extends('layouts.admin')
@section('title', $country->exists ? 'Изменить страну' : 'Новая страна')

@section('content')
<section class="card">
    <h1>{{ $country->exists ? 'Изменить страну' : 'Добавить страну' }}</h1>

    <form method="POST"
          action="{{ $country->exists ? route('admin.countries.update', $country) : route('admin.countries.store') }}">
        @csrf
        @if ($country->exists) @method('PUT') @endif

        <label for="name">Название</label>
        <input id="name" name="name" maxlength="50" required
               value="{{ old('name', $country->name) }}">

        <p><button type="submit">Сохранить</button>
            <a href="{{ route('admin.countries.index') }}">Отмена</a></p>
    </form>
</section>
@endsection
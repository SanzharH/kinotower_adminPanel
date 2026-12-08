@extends('layouts.admin')
@section('title', 'Страны')

@section('content')
<section class="card">
    <div class="actions">
        <h1>Страны</h1>
        <a class="button" href="{{ route('admin.countries.create') }}">Добавить страну</a>
    </div>

    <table>
        <thead><tr><th>Название</th><th>Фильмов</th><th>Действия</th></tr></thead>
        <tbody>
        @forelse ($countries as $country)
            <tr>
                <td>{{ $country->name }}</td>
                <td>{{ $country->films_count }}</td>
                <td class="actions">
                    <a href="{{ route('admin.countries.edit', $country) }}">Изменить</a>
                    <form class="inline" method="POST" action="{{ route('admin.countries.destroy', $country) }}">
                        @csrf @method('DdELETE')
                        <button class="danger" onclick="return confirm('Удалить страну?')">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3">Стран пока нет.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $countries->links() }}</div>
</section>
@endsection
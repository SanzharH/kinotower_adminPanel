@extends('layouts.admin')
@section('title', 'Пользователи')

@section('content')
<section class="card">
    <h1>Пользователи</h1>
    <p>
        <a href="{{ route('admin.users.index') }}">Активные</a> ·
        <a href="{{ route('admin.users.index', ['with_deleted' => 1]) }}">Включая удалённых</a>
    </p>

    <table>
        <thead><tr><th>ФИО</th><th>Email</th><th>Пол</th><th>Удалён</th><th>Действие</th></tr></thead>
        <tbody>
        @forelse ($users as $user)
            <tr>
                <td>{{ $user->fio }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->gender?->name ?? '—' }}</td>
                <td>{{ $user->trashed() ? 'Да' : 'Нет' }}</td>
                <td>
                    @if ($user->trashed())
                        <form method="POST" action="{{ route('admin.users.restore', $user->id) }}">
                            @csrf @method('PATCH')
                            <button>Восстановить</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}">
                            @csrf @method('DELETE')
                            <button class="danger">Удалить</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Пользователей нет.</td></tr>
        @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $users->links() }}</div>
</section>
@endsection
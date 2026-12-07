<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->boolean('with_deleted')
            ? User::withTrashed()
            : User::query();

        return view('users.index', [
            'users' => $query->with('gender')->orderBy('fio')
                ->paginate(15)->withQueryString(),
            'withDeleted' => $request->boolean('with_deleted'),
        ]);
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Пользователь удалён.');
    }

    public function restore(int $user): RedirectResponse
    {
        User::withTrashed()->findOrFail($user)->restore();

        return redirect()->route('admin.users.index', ['with_deleted' => 1])
            ->with('success', 'Пользователь восстановлен.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CountryController extends Controller
{
    public function index(): View
    {
        return view('countries.index', [
            'countries' => Country::withCount('films')
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('countries.form', ['country' => new Country()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:countries,name'],
        ]);

        Country::create($data);

        return redirect()->route('admin.countries.index')
            ->with('success', 'Страна добавлена.');
    }

    public function edit(Country $country): View
    {
        return view('countries.form', compact('country'));
    }

    public function update(Request $request, Country $country): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:countries,name,'.$country->id],
        ]);

        $country->update($data);

        return redirect()->route('admin.countries.index')
            ->with('success', 'Страна обновлена.');
    }

    public function destroy(Country $country): RedirectResponse
    {
        if ($country->films()->exists()) {
            return back()->with('error', 'Нельзя удалить страну, к которой привязаны фильмы.');
        }

        $country->delete();

        return redirect()->route('admin.countries.index')
            ->with('success', 'Страна удалена.');
    }
}

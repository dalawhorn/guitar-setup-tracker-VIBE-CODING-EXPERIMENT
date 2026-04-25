<?php

namespace App\Http\Controllers;

use App\Models\Guitar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class GuitarController extends Controller
{
    public function index(): View
    {
        $guitars = auth()->user()->guitars()->latest()->get();

        return view('guitars.index', compact('guitars'));
    }

    public function create(): View
    {
        return view('guitars.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:electric,acoustic,bass'],
            'preferred_unit' => ['required', 'in:imperial,metric'],
            'color' => ['nullable', 'string', 'max:255'],
            'pickups' => ['nullable', 'string', 'max:255'],
            'bridge_type' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        auth()->user()->guitars()->create($validated);

        return redirect()->route('guitars.index')->with('status', 'Guitar added successfully.');
    }

    public function show(Guitar $guitar): View
    {
        Gate::authorize('view', $guitar);

        return view('guitars.show', compact('guitar'));
    }

    public function edit(Guitar $guitar): View
    {
        Gate::authorize('update', $guitar);

        return view('guitars.edit', compact('guitar'));
    }

    public function update(Request $request, Guitar $guitar): RedirectResponse
    {
        Gate::authorize('update', $guitar);

        $validated = $request->validate([
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:electric,acoustic,bass'],
            'preferred_unit' => ['required', 'in:imperial,metric'],
            'color' => ['nullable', 'string', 'max:255'],
            'pickups' => ['nullable', 'string', 'max:255'],
            'bridge_type' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $guitar->update($validated);

        return redirect()->route('guitars.show', $guitar)->with('status', 'Guitar updated successfully.');
    }

    public function destroy(Guitar $guitar): RedirectResponse
    {
        Gate::authorize('delete', $guitar);

        $guitar->delete();

        return redirect()->route('guitars.index')->with('status', 'Guitar deleted successfully.');
    }
}

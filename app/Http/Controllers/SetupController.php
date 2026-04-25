<?php

namespace App\Http\Controllers;

use App\Models\Guitar;
use App\Models\Setup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SetupController extends Controller
{
    public function create(Guitar $guitar): View
    {
        Gate::authorize('view', $guitar);

        return view('setups.create', compact('guitar'));
    }

    public function store(Request $request, Guitar $guitar): RedirectResponse
    {
        Gate::authorize('view', $guitar);

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'measurements_before' => ['nullable', 'array'],
            'measurements_after' => ['nullable', 'array'],
            'work_done' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $guitar->setups()->create([
            ...$validated,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('guitars.show', $guitar)->with('status', 'Setup recorded successfully.');
    }

    public function show(Setup $setup): View
    {
        Gate::authorize('view', $setup);

        return view('setups.show', compact('setup'));
    }

    public function destroy(Setup $setup): RedirectResponse
    {
        Gate::authorize('delete', $setup);

        $guitar = $setup->guitar;
        $setup->delete();

        return redirect()->route('guitars.show', $guitar)->with('status', 'Setup deleted successfully.');
    }
}

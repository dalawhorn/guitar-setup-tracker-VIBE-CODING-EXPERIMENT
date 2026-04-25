@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    Record Setup - {{ $guitar->brand }} {{ $guitar->model }}
</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow rounded-lg p-6">
            <form action="{{ route('setups.store', $guitar) }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label for="date" class="block text-sm font-medium text-gray-700">Date *</label>
                    <input type="date" name="date" id="date" value="{{ old('date', date('Y-m-d')) }}" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Before Measurements ({{ $guitar->preferred_unit === 'imperial' ? 'inches' : 'mm' }})</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="measurements_before[action_low_e_12fret]" class="block text-sm font-medium text-gray-700">Action - Low E @ 12th Fret</label>
                                <input type="text" name="measurements_before[action_low_e_12fret]" id="measurements_before[action_low_e_12fret]"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="measurements_before[action_high_e_12fret]" class="block text-sm font-medium text-gray-700">Action - High E @ 12th Fret</label>
                                <input type="text" name="measurements_before[action_high_e_12fret]" id="measurements_before[action_high_e_12fret]"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="measurements_before[neck_relief]" class="block text-sm font-medium text-gray-700">Neck Relief</label>
                                <input type="text" name="measurements_before[neck_relief]" id="measurements_before[neck_relief]"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="measurements_before[pickup_neck]" class="block text-sm font-medium text-gray-700">Pickup Height - Neck</label>
                                <input type="text" name="measurements_before[pickup_neck]" id="measurements_before[pickup_neck]"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="measurements_before[pickup_bridge]" class="block text-sm font-medium text-gray-700">Pickup Height - Bridge</label>
                                <input type="text" name="measurements_before[pickup_bridge]" id="measurements_before[pickup_bridge]"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">After Measurements ({{ $guitar->preferred_unit === 'imperial' ? 'inches' : 'mm' }})</h3>
                        <div class="space-y-4">
                            <div>
                                <label for="measurements_after[action_low_e_12fret]" class="block text-sm font-medium text-gray-700">Action - Low E @ 12th Fret</label>
                                <input type="text" name="measurements_after[action_low_e_12fret]" id="measurements_after[action_low_e_12fret]"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="measurements_after[action_high_e_12fret]" class="block text-sm font-medium text-gray-700">Action - High E @ 12th Fret</label>
                                <input type="text" name="measurements_after[action_high_e_12fret]" id="measurements_after[action_high_e_12fret]"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="measurements_after[neck_relief]" class="block text-sm font-medium text-gray-700">Neck Relief</label>
                                <input type="text" name="measurements_after[neck_relief]" id="measurements_after[neck_relief]"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="measurements_after[pickup_neck]" class="block text-sm font-medium text-gray-700">Pickup Height - Neck</label>
                                <input type="text" name="measurements_after[pickup_neck]" id="measurements_after[pickup_neck]"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label for="measurements_after[pickup_bridge]" class="block text-sm font-medium text-gray-700">Pickup Height - Bridge</label>
                                <input type="text" name="measurements_after[pickup_bridge]" id="measurements_after[pickup_bridge]"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="work_done" class="block text-sm font-medium text-gray-700">Work Done</label>
                    <textarea name="work_done" id="work_done" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div class="mb-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes / Observations</label>
                    <textarea name="notes" id="notes" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div class="mt-6 flex justify-end gap-4">
                    <a href="{{ route('guitars.show', $guitar) }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                        Record Setup
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
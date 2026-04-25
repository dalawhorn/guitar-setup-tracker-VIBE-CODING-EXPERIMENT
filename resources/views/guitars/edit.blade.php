@extends('layouts.app')

@section('header')
<h2 class="font-semibold text-xl text-gray-800 leading-tight">
    Edit {{ $guitar->brand }} {{ $guitar->model }}
</h2>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow rounded-lg p-6">
            <form action="{{ route('guitars.update', $guitar) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="brand" class="block text-sm font-medium text-gray-700">Brand *</label>
                        <input type="text" name="brand" id="brand" value="{{ old('brand', $guitar->brand) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="model" class="block text-sm font-medium text-gray-700">Model *</label>
                        <input type="text" name="model" id="model" value="{{ old('model', $guitar->model) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="year" class="block text-sm font-medium text-gray-700">Year</label>
                        <input type="number" name="year" id="year" value="{{ old('year', $guitar->year) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="serial_number" class="block text-sm font-medium text-gray-700">Serial Number</label>
                        <input type="text" name="serial_number" id="serial_number" value="{{ old('serial_number', $guitar->serial_number) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700">Type *</label>
                        <select name="type" id="type" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="electric" {{ $guitar->type === 'electric' ? 'selected' : '' }}>Electric</option>
                            <option value="acoustic" {{ $guitar->type === 'acoustic' ? 'selected' : '' }}>Acoustic</option>
                            <option value="bass" {{ $guitar->type === 'bass' ? 'selected' : '' }}>Bass</option>
                        </select>
                    </div>

                    <div>
                        <label for="preferred_unit" class="block text-sm font-medium text-gray-700">Preferred Unit *</label>
                        <select name="preferred_unit" id="preferred_unit" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="imperial" {{ $guitar->preferred_unit === 'imperial' ? 'selected' : '' }}>Imperial (inches)</option>
                            <option value="metric" {{ $guitar->preferred_unit === 'metric' ? 'selected' : '' }}>Metric (mm)</option>
                        </select>
                    </div>

                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700">Color</label>
                        <input type="text" name="color" id="color" value="{{ old('color', $guitar->color) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="pickups" class="block text-sm font-medium text-gray-700">Pickups</label>
                        <input type="text" name="pickups" id="pickups" value="{{ old('pickups', $guitar->pickups) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label for="bridge_type" class="block text-sm font-medium text-gray-700">Bridge Type</label>
                        <input type="text" name="bridge_type" id="bridge_type" value="{{ old('bridge_type', $guitar->bridge_type) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="mt-6">
                    <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                    <textarea name="notes" id="notes" rows="3"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notes', $guitar->notes) }}</textarea>
                </div>

                <div class="mt-6 flex justify-between">
                    <button type="button" onclick="document.getElementById('delete-form').submit()" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Delete Guitar
                    </button>
                    <div class="flex gap-4">
                        <a href="{{ route('guitars.show', $guitar) }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Save Changes
                        </button>
                    </div>
                </div>
            </form>
            <form id="delete-form" action="{{ route('guitars.destroy', $guitar) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        </div>
    </div>
</div>
@endsection
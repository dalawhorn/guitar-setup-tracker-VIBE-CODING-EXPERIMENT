@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ $guitar->brand }} {{ $guitar->model }}
    </h2>
    <div class="flex gap-2">
        <a href="{{ route('guitars.edit', $guitar) }}" class="px-3 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
            Edit
        </a>
        <a href="{{ route('setups.create', $guitar) }}" class="px-3 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
            Record Setup
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('status'))
            <div class="mb-4 px-4 py-3 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('status') }}
            </div>
        @endisset

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Details</h3>
                    <dl class="grid grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Brand</dt>
                            <dd class="text-gray-900">{{ $guitar->brand }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Model</dt>
                            <dd class="text-gray-900">{{ $guitar->model }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Year</dt>
                            <dd class="text-gray-900">{{ $guitar->year ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Serial Number</dt>
                            <dd class="text-gray-900">{{ $guitar->serial_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Type</dt>
                            <dd class="text-gray-900 capitalize">{{ $guitar->type }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Preferred Unit</dt>
                            <dd class="text-gray-900 capitalize">{{ $guitar->preferred_unit }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Color</dt>
                            <dd class="text-gray-900">{{ $guitar->color ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500">Pickups</dt>
                            <dd class="text-gray-900">{{ $guitar->pickups ?? 'N/A' }}</dd>
                        </div>
                        <div class="col-span-2">
                            <dt class="text-sm font-medium text-gray-500">Bridge Type</dt>
                            <dd class="text-gray-900">{{ $guitar->bridge_type ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>

                @if($guitar->notes)
                    <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Notes</h3>
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $guitar->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Setup History</h3>
                    @if($guitar->setups->isEmpty())
                        <p class="text-gray-500 text-sm">No setups recorded yet.</p>
                    @else
                        <ul class="space-y-4">
                            @foreach($guitar->setups as $setup)
                                <li class="border-l-2 border-indigo-200 pl-4">
                                    <a href="{{ route('setups.show', $setup) }}" class="block hover:text-indigo-600">
                                        <p class="text-sm font-medium text-gray-900">{{ $setup->date->format('M j, Y') }}</p>
                                        @if($setup->work_done)
                                            <p class="text-xs text-gray-500 truncate">{{ $setup->work_done }}</p>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
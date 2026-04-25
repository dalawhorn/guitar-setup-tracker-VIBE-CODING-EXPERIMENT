@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Setup - {{ $setup->guitar->brand }} {{ $setup->guitar->model }}
    </h2>
    <div class="flex gap-2">
        <form action="{{ route('setups.destroy', $setup) }}" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700"
                onclick="return confirm('Are you sure you want to delete this setup record?')">
                Delete
            </button>
        </form>
    </div>
</div>
@endsection

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4 text-sm text-gray-500">
            <a href="{{ route('guitars.show', $setup->guitar) }}" class="text-indigo-600 hover:text-indigo-800">
                &larr; Back to {{ $setup->guitar->brand }} {{ $setup->guitar->model }}
            </a>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Setup Date</h3>
            <p class="text-gray-700">{{ $setup->date->format('F j, Y') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Before Measurements</h3>
                @if($setup->measurements_before && count($setup->measurements_before) > 0)
                    <dl class="space-y-3">
                        @foreach($setup->measurements_before as $key => $value)
                            @if($value)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">{{ ucwords(str_replace('_', ' ', $key)) }}</dt>
                                    <dd class="text-gray-900">{{ $value }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                @else
                    <p class="text-gray-500 text-sm">No measurements recorded</p>
                @endif
            </div>

            <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">After Measurements</h3>
                @if($setup->measurements_after && count($setup->measurements_after) > 0)
                    <dl class="space-y-3">
                        @foreach($setup->measurements_after as $key => $value)
                            @if($value)
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">{{ ucwords(str_replace('_', ' ', $key)) }}</dt>
                                    <dd class="text-gray-900">{{ $value }}</dd>
                                </div>
                            @endif
                        @endforeach
                    </dl>
                @else
                    <p class="text-gray-500 text-sm">No measurements recorded</p>
                @endif
            </div>
        </div>

        @if($setup->work_done)
            <div class="bg-white overflow-hidden shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Work Done</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $setup->work_done }}</p>
            </div>
        @endif

        @if($setup->notes)
            <div class="bg-white overflow-hidden shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Notes & Observations</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $setup->notes }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
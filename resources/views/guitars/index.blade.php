@extends('layouts.app')

@section('header')
<div class="flex justify-between items-center">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        My Guitars
    </h2>
    <a href="{{ route('guitars.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
        Add Guitar
    </a>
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

        @if($guitars->isEmpty())
            <div class="bg-white overflow-hidden shadow rounded-lg p-6 text-center text-gray-500">
                <p>No guitars yet. Add your first guitar to get started!</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($guitars as $guitar)
                    <a href="{{ route('guitars.show', $guitar) }}" class="block bg-white overflow-hidden shadow rounded-lg hover:shadow-md transition">
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $guitar->brand }} {{ $guitar->model }}</h3>
                                    <p class="text-sm text-gray-500">{{ $guitar->year ?? 'N/A' }}</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    {{ $guitar->type }}
                                </span>
                            </div>
                            <div class="mt-4 text-sm text-gray-500">
                                @if($guitar->color)
                                    <p>Color: {{ $guitar->color }}</p>
                                @endif
                                @if($guitar->pickups)
                                    <p>Pickups: {{ $guitar->pickups }}</p>
                                @endif
                                @if($guitar->preferred_unit)
                                    <p>Units: {{ $guitar->preferred_unit }}</p>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
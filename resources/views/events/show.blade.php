@extends('layouts.app')

@section('content')
<div class="container">
    @include('partials.flash')

    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-2xl font-semibold">{{ $event->title }}</h1>
            <div class="text-sm text-gray-600 dark:text-gray-300">{{ $event->venue }} — {{ $event->start_at }}</div>
        </div>
        <div class="text-sm">Price: <strong>{{ number_format($event->price, 2) }}</strong></div>
    </div>

    <div class="p-4 bg-white dark:bg-gray-800 border rounded-sm mb-4">
        {{ $event->description }}
    </div>

    <p><strong>Capacity:</strong> {{ $event->capacity }}</p>

    @auth
        <div class="mt-4 flex items-center gap-3">
            <a href="{{ route('events.create-booking', $event) }}" class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Book Event
            </a>
        </div>
    @else
        <p class="mt-4"><a href="{{ route('login') }}" class="underline">Log in</a> to book.</p>
    @endauth
</div>
@endsection

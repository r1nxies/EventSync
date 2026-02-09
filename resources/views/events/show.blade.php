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
        <form action="{{ route('events.book', $event) }}" method="POST" class="mt-4 flex items-center gap-3">
            @csrf
            <label for="seats_reserved">Seats</label>
            <input class="border rounded px-2 py-1" type="number" name="seats_reserved" id="seats_reserved" value="1" min="1" />
            <button class="px-3 py-1 bg-[#1b1b18] text-white rounded-sm" type="submit">Book</button>
        </form>
    @else
        <p class="mt-4"><a href="{{ route('login') }}" class="underline">Log in</a> to book.</p>
    @endauth
</div>
@endsection

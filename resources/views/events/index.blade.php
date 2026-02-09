@extends('layouts.app')

@section('content')
<div class="container">
    @include('partials.flash')

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold">{{ config('app.name') }} — Events</h1>
        @auth
            <a href="{{ route('events.create') }}" class="px-3 py-1 bg-[#1b1b18] text-white rounded-sm">Create Event</a>
        @endauth
    </div>

    <div class="grid grid-cols-1 gap-4">
        @forelse($events as $event)
            <div class="p-4 border rounded-sm bg-white dark:bg-gray-800">
                <h3 class="text-lg font-medium"><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">{{ $event->venue }} — {{ $event->start_at }}</p>
                <p class="mt-2">Price: <strong>{{ number_format($event->price, 2) }}</strong></p>
            </div>
        @empty
            <div>No events yet.</div>
        @endforelse
    </div>

    <div class="mt-6">{{ $events->links() }}</div>
</div>
@endsection

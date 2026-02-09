@extends('layouts.app')

@section('content')
<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 bg-white">
        <div class="flex items-center justify-between mb-4">
          <h1 class="text-2xl font-semibold">Booking #{{ $booking->id }}</h1>
          <div class="text-sm">Status: <strong>{{ $booking->status }}</strong></div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
          <div class="p-6 border rounded-lg">
            <div class="text-sm text-gray-500">Event</div>
            <div class="font-semibold text-lg">{{ $booking->event->title }}</div>
            <div class="text-sm text-gray-500 mt-2">Venue</div>
            <div>{{ $booking->event->venue }}</div>
          </div>

          <div class="p-6 border rounded-lg">
            <div class="text-sm text-gray-500">Seats Reserved</div>
            <div class="font-semibold">{{ $booking->seats_reserved }}</div>
            <div class="mt-4 text-sm text-gray-500">Total Price</div>
            <div class="font-semibold">{{ number_format($booking->total_price, 2) }}</div>
          </div>
        </div>

        <div class="mt-6 flex gap-3">
          <a href="{{ route('bookings.index') }}" class="px-4 py-2 border rounded">Back</a>
          <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Cancel booking?');">
            @csrf
            @method('DELETE')
            <button class="px-4 py-2 bg-red-600 text-white rounded">Cancel Booking</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

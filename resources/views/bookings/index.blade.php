@extends('layouts.app')

@section('content')
<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 bg-white">
        <div class="flex items-center justify-between mb-6">
          <h1 class="text-2xl font-semibold">Your Bookings</h1>
          <span class="text-sm text-gray-600">Total: {{ $bookings->total() }}</span>
        </div>

        <div class="grid gap-4">
          @forelse($bookings as $booking)
            <div class="p-6 border rounded-lg hover:shadow-md transition">
              <div class="flex items-start justify-between">
                <div>
                  <h3 class="text-lg font-medium"><a href="{{ route('bookings.show', $booking) }}">{{ $booking->event->title }}</a></h3>
                  <div class="text-sm text-gray-500">{{ $booking->event->venue }} — {{ $booking->created_at->format('Y-m-d') }}</div>
                </div>
                <div class="text-right">
                  <div class="text-sm text-gray-500">Seats</div>
                  <div class="text-lg font-semibold">{{ $booking->seats_reserved }}</div>
                </div>
              </div>

              <div class="mt-4 flex items-center justify-between">
                <div>
                  <div class="text-sm text-gray-500">Total</div>
                  <div class="font-semibold">{{ number_format($booking->total_price, 2) }}</div>
                </div>
                <div class="flex gap-2">
                  <a href="{{ route('bookings.show', $booking) }}" class="px-3 py-1 border rounded text-sm">View</a>
                  <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Cancel booking?');">
                    @csrf
                    @method('DELETE')
                    <button class="px-3 py-1 bg-red-600 text-white rounded text-sm">Cancel</button>
                  </form>
                </div>
              </div>
            </div>
          @empty
            <div class="p-6 text-gray-600">No bookings yet.</div>
          @endforelse
        </div>

        <div class="mt-6">{{ $bookings->links() }}</div>
      </div>
    </div>
  </div>
</div>
@endsection

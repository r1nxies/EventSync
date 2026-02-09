@extends('layouts.app')

@section('content')
<div class="py-12">
  <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
      <div class="flex items-center justify-between mb-6">
        <div>
          <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Your Profile</h1>
          <p class="text-sm text-gray-600 dark:text-gray-400">Manage your bookings and payment history.</p>
        </div>
        <div class="text-right">
          <div class="text-sm text-gray-500">Total Paid</div>
          <div class="text-xl font-bold text-green-600">${{ number_format($totalPaid, 2) }}</div>
        </div>
      </div>

      <div class="grid md:grid-cols-3 gap-6">
        <div class="md:col-span-2">
          <h2 class="text-lg font-semibold mb-4">My Bookings</h2>

          @forelse($bookings as $booking)
            <div class="p-4 border rounded-lg mb-3 bg-white/50">
              <div class="flex items-start justify-between">
                <div>
                  <div class="font-semibold text-gray-900 dark:text-white">{{ $booking->event->title }}</div>
                  <div class="text-sm text-gray-600 dark:text-gray-400">{{ $booking->event->venue }} • {{ $booking->event->start_at->format('M d, Y H:i') }}</div>
                  <div class="text-sm text-gray-600 mt-1">Purpose: {{ $booking->purpose ?? '—' }}</div>
                </div>
                <div class="text-right">
                  <div class="font-semibold">{{ $booking->seats_reserved }} seats</div>
                  <div class="text-sm text-gray-600">${{ number_format($booking->total_price, 2) }}</div>
                  <div class="text-sm text-gray-500 mt-2">{{ ucfirst($booking->status) }}</div>
                </div>
              </div>

              <div class="mt-3 flex gap-2 justify-end">
                <a href="{{ route('bookings.show', $booking) }}" class="px-3 py-1 bg-blue-600 text-white rounded-md text-sm">View</a>
                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Cancel booking?');">
                  @csrf
                  @method('DELETE')
                  <button class="px-3 py-1 border rounded text-sm">Cancel</button>
                </form>
              </div>
            </div>
          @empty
            <div class="text-gray-600">You have no bookings yet.</div>
          @endforelse
        </div>

        <aside class="bg-white dark:bg-gray-900 p-4 rounded-lg border">
          <h3 class="font-semibold mb-3">Payment Methods</h3>
          <p class="text-sm text-gray-600 mb-3">Saved payment methods are not stored yet. Payments are simulated on booking creation.</p>

          <h3 class="font-semibold mt-4 mb-2">Recent Payments</h3>
          @forelse($bookings->where('status', 'confirmed')->take(5) as $b)
            <div class="flex items-center justify-between text-sm py-2 border-b last:border-b-0">
              <div>
                <div class="font-medium">{{ $b->event->title }}</div>
                <div class="text-xs text-gray-500">{{ ucfirst($b->payment_method) }}</div>
              </div>
              <div class="font-semibold">${{ number_format($b->total_price, 2) }}</div>
            </div>
          @empty
            <div class="text-sm text-gray-600">No payments yet.</div>
          @endforelse
        </aside>
      </div>
    </div>
  </div>
</div>
@endsection

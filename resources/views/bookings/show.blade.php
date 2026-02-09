@extends('layouts.app')

@section('content')
<div class="py-12">
  <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 bg-white">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h1 class="text-2xl font-semibold">Booking #{{ $booking->id }}</h1>
            <p class="text-gray-600 text-sm mt-1">{{ $booking->created_at->format('M d, Y \a\t H:i') }}</p>
          </div>
          <div class="text-right">
            <div class="text-sm text-gray-500">Status</div>
            <div class="font-semibold">
              <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                @if($booking->status === 'confirmed') bg-green-100 text-green-800
                @elseif($booking->status === 'pending') bg-yellow-100 text-yellow-800
                @elseif($booking->status === 'cancelled') bg-red-100 text-red-800
                @else bg-gray-100 text-gray-800
                @endif
              ">
                {{ ucfirst($booking->status) }}
              </span>
            </div>
          </div>
        </div>

        <div class="space-y-6">
          <!-- Event Details -->
          <div class="border rounded-lg p-4 bg-gray-50">
            <h3 class="text-lg font-semibold mb-4">Event Details</h3>
            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <div class="text-sm text-gray-600">Event</div>
                <div class="font-semibold">{{ $booking->event->title }}</div>
              </div>
              <div>
                <div class="text-sm text-gray-600">Venue</div>
                <div class="font-semibold">{{ $booking->event->venue }}</div>
              </div>
              <div>
                <div class="text-sm text-gray-600">Date & Time</div>
                <div class="font-semibold">{{ $booking->event->start_at->format('M d, Y \a\t H:i') }}</div>
              </div>
              <div>
                <div class="text-sm text-gray-600">Capacity</div>
                <div class="font-semibold">{{ $booking->event->capacity }} seats</div>
              </div>
            </div>
          </div>

          <!-- Booking Details -->
          <div class="border rounded-lg p-4 bg-gray-50">
            <h3 class="text-lg font-semibold mb-4">Booking Information</h3>
            <div class="grid md:grid-cols-2 gap-6">
              <div>
                <div class="text-sm text-gray-600">Purpose of Event</div>
                <div class="font-semibold text-gray-800 mt-1">{{ $booking->purpose ?? 'N/A' }}</div>
              </div>
              <div>
                <div class="text-sm text-gray-600">Speakers/Host</div>
                <div class="font-semibold text-gray-800 mt-1">{{ $booking->speakers_host ?? 'N/A' }}</div>
              </div>
              <div>
                <div class="text-sm text-gray-600">Number of Seats</div>
                <div class="font-semibold text-gray-800 mt-1">{{ $booking->seats_reserved }}</div>
              </div>
              <div>
                <div class="text-sm text-gray-600">Seats Available</div>
                <div class="font-semibold text-gray-800 mt-1">{{ $booking->event->capacity - $booking->event->bookings()->sum('seats_reserved') }}</div>
              </div>
              @if($booking->venue_notes)
              <div class="md:col-span-2">
                <div class="text-sm text-gray-600">Venue Notes</div>
                <div class="font-semibold text-gray-800 mt-1">{{ $booking->venue_notes }}</div>
              </div>
              @endif
            </div>
          </div>

          <!-- Payment Details -->
          <div class="border rounded-lg p-4 bg-gray-50">
            <h3 class="text-lg font-semibold mb-4">Payment Details</h3>
            <div class="grid md:grid-cols-2 gap-6">
              <div>
                <div class="text-sm text-gray-600">Payment Method</div>
                <div class="font-semibold text-gray-800 mt-1">
                  @switch($booking->payment_method)
                    @case('credit_card')
                      Credit Card
                      @break
                    @case('bank_transfer')
                      Bank Transfer
                      @break
                    @case('cash')
                      Cash
                      @break
                    @default
                      {{ ucfirst($booking->payment_method) }}
                  @endswitch
                </div>
              </div>
              <div>
                <div class="text-sm text-gray-600">Price per Seat</div>
                <div class="font-semibold text-gray-800 mt-1">${{ number_format($booking->event->price, 2) }}</div>
              </div>
              <div>
                <div class="text-sm text-gray-600">Total Amount</div>
                <div class="font-semibold text-lg text-green-600 mt-1">${{ number_format($booking->total_price, 2) }}</div>
              </div>
            </div>
          </div>
        </div>

        <div class="mt-8 flex gap-3">
          <a href="{{ route('bookings.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition">
            Back to Bookings
          </a>
          @if($booking->status !== 'cancelled')
          <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');" class="ml-auto">
            @csrf
            @method('DELETE')
            <button class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
              Cancel Booking
            </button>
          </form>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="py-12">
  <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6 bg-white">
        <div class="mb-6">
          <h1 class="text-2xl font-semibold">Book Event</h1>
          <p class="text-gray-600 text-sm mt-1">{{ $event->title }}</p>
        </div>

        <!-- Event Info Banner -->
        <div class="mb-8 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg">
          <h2 class="text-lg font-semibold text-gray-900 mb-3">{{ $event->title }}</h2>
          <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <div>
              <div class="text-xs font-medium text-gray-600 uppercase">Date & Time</div>
              <div class="text-sm font-semibold text-gray-900">{{ $event->start_at->format('M d, Y H:i') }}</div>
            </div>
            <div>
              <div class="text-xs font-medium text-gray-600 uppercase">Venue</div>
              <div class="text-sm font-semibold text-gray-900">{{ $event->venue }}</div>
            </div>
            <div>
              <div class="text-xs font-medium text-gray-600 uppercase">Price</div>
              <div class="text-sm font-semibold text-gray-900">${{ number_format($event->price, 2) }}</div>
            </div>
          </div>
        </div>

        <form action="{{ route('events.book', $event) }}" method="POST" class="space-y-6">
          @csrf

          <!-- Purpose of Event -->
          <div>
            <label for="purpose" class="block text-sm font-medium text-gray-700 mb-1">
              Purpose of Event <span class="text-red-500">*</span>
            </label>
            <textarea
              id="purpose"
              name="purpose"
              rows="3"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('purpose') border-red-500 @enderror"
              placeholder="Describe the purpose of your event booking..."
              value="{{ old('purpose') }}"
            >{{ old('purpose') }}</textarea>
            @error('purpose')
              <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>


          <!-- Speakers/Host -->
          <div>
            <label for="speakers_host" class="block text-sm font-medium text-gray-700 mb-1">
              Speakers/Host <span class="text-red-500">*</span>
            </label>
            <input
              type="text"
              id="speakers_host"
              name="speakers_host"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('speakers_host') border-red-500 @enderror"
              placeholder="Enter name(s) of speakers or host(s)"
              value="{{ old('speakers_host') }}"
            />
            @error('speakers_host')
              <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>

          <!-- Venue Notes -->
          <div>
            <label for="venue_notes" class="block text-sm font-medium text-gray-700 mb-1">
              Additional Venue Notes
            </label>
            <textarea
              id="venue_notes"
              name="venue_notes"
              rows="2"
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('venue_notes') border-red-500 @enderror"
              placeholder="Any special requests or notes about the venue..."
              value="{{ old('venue_notes') }}"
            >{{ old('venue_notes') }}</textarea>
            @error('venue_notes')
              <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>

          <!-- Number of Seats -->
          <div>
            <label for="seats_reserved" class="block text-sm font-medium text-gray-700 mb-1">
              Number of Seats <span class="text-red-500">*</span>
            </label>
            <div class="flex items-center gap-3">
              <input
                type="number"
                id="seats_reserved"
                name="seats_reserved"
                min="1"
                max="{{ $event->capacity - $event->bookings()->sum('seats_reserved') }}"
                required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('seats_reserved') border-red-500 @enderror"
                value="{{ old('seats_reserved', 1) }}"
              />
            </div>
            <p class="text-sm text-gray-600 mt-2">
              Available seats: {{ $event->capacity - $event->bookings()->sum('seats_reserved') }} / {{ $event->capacity }}
            </p>
            @error('seats_reserved')
              <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>

          <!-- Payment Method -->
          <div>
            <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">
              Payment Method <span class="text-red-500">*</span>
            </label>
            <select
              id="payment_method"
              name="payment_method"
              required
              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition @error('payment_method') border-red-500 @enderror"
            >
              <option value="">-- Select Payment Method --</option>
              <option value="credit_card" {{ old('payment_method') === 'credit_card' ? 'selected' : '' }}>
                Credit Card
              </option>
              <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>
                Bank Transfer
              </option>
              <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>
                Cash
              </option>
            </select>
            @error('payment_method')
              <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
          </div>

          <!-- Summary -->
          <div class="bg-gradient-to-r from-gray-50 to-blue-50 p-5 rounded-lg border border-blue-200 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Booking Summary</h3>
            <div class="space-y-1 text-sm">
              <div class="flex justify-between">
                <span class="text-gray-600">Price per seat:</span>
                <span class="font-medium">${{ number_format($event->price, 2) }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-gray-600">Number of seats:</span>
                <span class="font-medium" id="seats_display">1</span>
              </div>
              <div class="flex justify-between pt-3 border-t border-blue-200">
                <span class="text-gray-900 font-semibold">Total Amount:</span>
                <span class="font-bold text-lg text-blue-600">$<span id="total_display">{{ number_format($event->price, 2) }}</span></span>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex gap-3 justify-end pt-6 border-t border-gray-200">
            <a href="{{ route('events.show', $event) }}" class="px-6 py-2.5 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition font-medium">
              Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium shadow-md hover:shadow-lg">
              Create Booking
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('seats_reserved').addEventListener('change', function() {
  const seats = parseInt(this.value) || 1;
  const price = {{ $event->price }};
  const total = seats * price;
  
  document.getElementById('seats_display').textContent = seats;
  document.getElementById('total_display').textContent = total.toFixed(2);
});
</script>
@endsection

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('partials.hero')

            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div class="grid md:grid-cols-3 gap-6">
                        <!-- Welcome Card -->
                        <div class="md:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-2">Welcome back, {{ Auth::user()->name }}!</h2>
                                <p class="text-gray-600 dark:text-gray-300">Manage your bookings, explore events, and discover amazing experiences.</p>
                            </div>
                        </div>

                        <!-- Quick Stats -->
                        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6">
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-blue-600">{{ Auth::user()->bookings()->count() }}</div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400">Active Bookings</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Bookings -->
                    <div class="mt-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Your Recent Bookings</h3>
                                <a href="{{ route('bookings.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">View All</a>
                            </div>

                            @php $bookings = Auth::user()->bookings()->with('event')->latest()->take(3)->get(); @endphp

                            @forelse($bookings as $booking)
                                <div class="flex items-center justify-between py-3 border-b last:border-b-0">
                                    <div>
                                        <div class="font-medium text-gray-900 dark:text-white">{{ $booking->event->title }}</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400">{{ $booking->event->venue }} • {{ $booking->created_at->format('M d, Y') }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-medium text-gray-900 dark:text-white">{{ $booking->seats_reserved }} seats</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400">${{ number_format($booking->total_price, 2) }}</div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6 text-gray-600 dark:text-gray-400">No bookings yet. <a href="{{ route('events.index') }}" class="text-blue-600 hover:text-blue-700 font-medium">Explore events</a></div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-6 grid md:grid-cols-2 gap-6">
                        <a href="{{ route('events.index') }}" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-lg">Explore Events</h3>
                                    <p class="text-blue-100 text-sm">Find and book amazing events</p>
                                </div>
                                <svg class="w-8 h-8 text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </div>
                        </a>

                        <a href="{{ route('bookings.index') }}" class="bg-gradient-to-r from-indigo-600 to-indigo-700 text-white overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-lg transition">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-lg">My Bookings</h3>
                                    <p class="text-indigo-100 text-sm">View and manage your bookings</p>
                                </div>
                                <svg class="w-8 h-8 text-indigo-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

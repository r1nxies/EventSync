<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Show the form for creating a new booking.
     */
    public function create(Event $event)
    {
        return view('bookings.create', compact('event'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Event $event)
    {
        $data = $request->validate([
            'seats_reserved' => 'required|integer|min:1',
            'purpose' => 'required|string|max:500',
            'speakers_host' => 'required|string|max:500',
            'venue_notes' => 'nullable|string|max:500',
            'payment_method' => 'required|string|in:credit_card,bank_transfer,cash',
        ]);

        $available = $event->capacity - $event->bookings()->sum('seats_reserved');

        if ($data['seats_reserved'] > $available) {
            return back()->withErrors(['seats_reserved' => 'Not enough seats available.'])->withInput();
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
            'seats_reserved' => $data['seats_reserved'],
            'total_price' => $data['seats_reserved'] * $event->price,
            'status' => 'pending',
            'purpose' => $data['purpose'],
            'speakers_host' => $data['speakers_host'],
            'venue_notes' => $data['venue_notes'] ?? null,
            'payment_method' => $data['payment_method'],
        ]);

        return redirect()->route('bookings.show', $booking)->with('success', 'Booking created successfully. Please review and confirm.');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::with('event')->where('user_id', Auth::id())->paginate(12);
        return view('bookings.index', compact('bookings'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        $this->authorize('view', $booking);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $this->authorize('delete', $booking);

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking cancelled.');
    }
}

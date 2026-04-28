<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['guest:id,first_name,last_name,email', 'room.property']);

        // Filters
        if ($request->filled('check_in_date')) {
            $query->where('check_in_date', '>=', $request->check_in_date);
        }
        if ($request->filled('check_out_date')) {
            $query->where('check_out_date', '<=', $request->check_out_date);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('guest_id')) {
            $query->where('guest_id', $request->guest_id);
        }

        $bookings = $query->paginate(10);

        return Inertia::render('bookings/Index', [
            'bookings' => $bookings,
            'guests' => Guest::select('id', 'first_name', 'last_name', 'email')
                ->get()
                ->map(function ($guest) {
                    return [
                        'id' => $guest->id,
                        'name' => $guest->name,
                    ];
                }),
            'filters' => $request->only(['check_in_date', 'check_out_date', 'status', 'guest_id']),
            'bookingStatuses' => ['confirmed', 'checked_in', 'checked_out', 'cancelled'],
        ]);
    }

    public function create()
    {
        return Inertia::render('bookings/Create', [
            'guests' => Guest::select('id', 'first_name', 'last_name', 'email')
                ->get()
                ->map(function ($guest) {
                    return [
                        'id' => $guest->id,
                        'name' => $guest->name,
                    ];
                }),
            'rooms' => Room::with('property')->where('status', 'vacant')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'total_guests' => 'required|integer|min:1',
            'status' => 'required|in:confirmed,checked_in,checked_out,cancelled',
            'notes' => 'nullable|string',
        ]);

        Booking::create($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }

    public function show(Booking $booking)
    {
        $booking->load(['guest', 'room.property']);

        return Inertia::render('bookings/Show', [
            'booking' => $booking,
        ]);
    }

    public function edit(Booking $booking)
    {
        $booking->load(['guest:id,first_name,last_name,email', 'room.property']);

        return Inertia::render('bookings/Edit', [
            'booking' => $booking,
            'guests' => Guest::select('id', 'first_name', 'last_name', 'email')
                ->get()
                ->map(function ($guest) {
                    return [
                        'id' => $guest->id,
                        'name' => $guest->name,
                    ];
                }),
            'rooms' => Room::with('property')->get(),
        ]);
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'total_guests' => 'required|integer|min:1',
            'status' => 'required|in:confirmed,checked_in,checked_out,cancelled',
            'notes' => 'nullable|string',
        ]);

        $booking->update($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }
}

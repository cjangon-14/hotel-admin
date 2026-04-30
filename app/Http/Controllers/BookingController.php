<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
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
            'bookingStatuses' => ['pending', 'confirmed', 'checked_in', 'checked_out', 'cancelled'],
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
        $validator = Validator::make($request->all(), [
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'total_guests' => 'required|integer|min:1',
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
            'notes' => 'nullable|string',
        ]);

        $validator->after(function ($validator) use ($request) {
            $room = Room::find($request->room_id);

            if ($room && $request->filled('total_guests') && $request->total_guests > $room->capacity) {
                $validator->errors()->add(
                    'total_guests',
                    "Guest party size ({$request->total_guests}) exceeds room capacity ({$room->capacity}).",
                );
            }
        });

        $validated = $validator->validate();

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
        $validator = Validator::make($request->all(), [
            'guest_id' => 'required|exists:guests,id',
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'total_guests' => 'required|integer|min:1',
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
            'notes' => 'nullable|string',
        ]);

        $validator->after(function ($validator) use ($request) {
            $room = Room::find($request->room_id);

            if ($room && $request->filled('total_guests') && $request->total_guests > $room->capacity) {
                $validator->errors()->add(
                    'total_guests',
                    "Guest party size ({$request->total_guests}) exceeds room capacity ({$room->capacity}).",
                );
            }
        });

        $validated = $validator->validate();

        $booking->update($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }
}

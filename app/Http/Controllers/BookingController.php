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
            $query->whereDate('check_in_date', '>=', $request->check_in_date);
        }
        if ($request->filled('check_out_date')) {
            $query->whereDate('check_out_date', '<=', $request->check_out_date);
        }
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->filled('guest_id')) {
            $query->where('guest_id', $request->guest_id);
        }
        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        $bookings = $query->latest('created_at')->paginate(10);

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
            'rooms' => Room::with('property')->get(['id', 'room_number', 'property_id']),
            'filters' => $request->only(['check_in_date', 'check_out_date', 'status', 'guest_id', 'room_id']),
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

            // Check for exact duplicate booking (same guest, room, and dates)
            $duplicateBooking = Booking::where('guest_id', $request->guest_id)
                ->where('room_id', $request->room_id)
                ->where('check_in_date', $request->check_in_date)
                ->where('check_out_date', $request->check_out_date)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($duplicateBooking) {
                $validator->errors()->add(
                    'room_id',
                    'A booking already exists for this guest, room and dates.',
                );
            }

            // Check for overlapping bookings on the same room
            $overlappingBooking = Booking::where('room_id', $request->room_id)
                ->where('status', '!=', 'cancelled')
                ->where(function ($query) use ($request) {
                    $query->whereBetween('check_in_date', [$request->check_in_date, $request->check_out_date])
                        ->orWhereBetween('check_out_date', [$request->check_in_date, $request->check_out_date])
                        ->orWhere(function ($q) use ($request) {
                            $q->where('check_in_date', '<=', $request->check_in_date)
                                ->where('check_out_date', '>=', $request->check_out_date);
                        });
                })
                ->exists();

            if ($overlappingBooking) {
                $validator->errors()->add(
                    'check_in_date',
                    'This room is already booked for the selected dates.',
                );
            }
        });

        $validated = $validator->validate();

        // --- FIX: Calculate total_price ---
        $checkIn = \Carbon\Carbon::parse($validated['check_in_date']);
        $checkOut = \Carbon\Carbon::parse($validated['check_out_date']);
        $nights = $checkIn->diffInDays($checkOut);
        $nights = $nights <= 0 ? 1 : $nights; // Ensure at least 1 night is charged

        // Replace 150 with $room->price if you have a price column in your rooms table
        $pricePerNight = 150;
        $validated['total_price'] = $nights * $pricePerNight;
        // ----------------------------------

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

        $validator->after(function ($validator) use ($request, $booking) {
            $room = Room::find($request->room_id);

            if ($room && $request->filled('total_guests') && $request->total_guests > $room->capacity) {
                $validator->errors()->add(
                    'total_guests',
                    "Guest party size ({$request->total_guests}) exceeds room capacity ({$room->capacity}).",
                );
            }

            // Check for exact duplicate booking (same guest, room, and dates)
            $duplicateBooking = Booking::where('guest_id', $request->guest_id)
                ->where('room_id', $request->room_id)
                ->where('check_in_date', $request->check_in_date)
                ->where('check_out_date', $request->check_out_date)
                ->where('status', '!=', 'cancelled')
                ->where('id', '!=', $booking->id)
                ->exists();

            if ($duplicateBooking) {
                $validator->errors()->add(
                    'room_id',
                    'A booking already exists for this guest, room and dates.',
                );
            }

            // Check for overlapping bookings on the same room (exclude current booking)
            $overlappingBooking = Booking::where('room_id', $request->room_id)
                ->where('id', '!=', $booking->id)
                ->where('status', '!=', 'cancelled')
                ->where(function ($query) use ($request) {
                    $query->whereBetween('check_in_date', [$request->check_in_date, $request->check_out_date])
                        ->orWhereBetween('check_out_date', [$request->check_in_date, $request->check_out_date])
                        ->orWhere(function ($q) use ($request) {
                            $q->where('check_in_date', '<=', $request->check_in_date)
                                ->where('check_out_date', '>=', $request->check_out_date);
                        });
                })
                ->exists();

            if ($overlappingBooking) {
                $validator->errors()->add(
                    'check_in_date',
                    'This room is already booked for the selected dates.',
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

<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class GuestController extends Controller
{
    /**
     * Display a listing of guests with pagination and search
     */
    public function index(Request $request)
    {
        $query = Guest::withCount('bookings');

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $guests = $query->latest('created_at')->paginate(10);

        return Inertia::render('guests/Index', [
            'guests' => $guests,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Show the form for creating a new guest
     */
    public function create()
    {
        return Inertia::render('guests/Create');
    }

    /**
     * Store a newly created guest
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|unique:guests,email',
            'phone' => 'nullable|string|max:20|unique:guests,phone',
            'date_of_birth' => 'nullable|date|before:today',
            'id_number' => 'nullable|string|max:50|unique:guests,id_number',
            'notes' => 'nullable|string|max:1000',
        ]);

        Guest::create($validated);

        return redirect()->route('guests.index')->with('success', 'Guest created successfully.');
    }

    /**
     * Display the specified guest with booking history
     */
    public function show(Guest $guest)
    {
        $guest->load('bookings.room.property');

        return Inertia::render('guests/Show', [
            'guest' => $guest,
            'bookings' => $guest->bookings()->with('room.property')->get(),
        ]);
    }

    /**
     * Show the form for editing the specified guest
     */
    public function edit(Guest $guest)
    {
        return Inertia::render('guests/Edit', [
            'guest' => $guest,
        ]);
    }

    /**
     * Update the specified guest
     */
    public function update(Request $request, Guest $guest)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|unique:guests,email,' . $guest->id,
            'phone' => 'nullable|string|max:20|unique:guests,phone,' . $guest->id,
            'date_of_birth' => 'nullable|date|before:today',
            'id_number' => 'nullable|string|max:50|unique:guests,id_number,' . $guest->id,
            'notes' => 'nullable|string|max:1000',
        ]);

        $guest->update($validated);

        return redirect()->route('guests.index')->with('success', 'Guest updated successfully.');
    }

    /**
     * Remove the specified guest
     */
    public function destroy(Guest $guest)
    {
        // Optional: prevent deletion if guest has active/pending bookings
        if ($guest->bookings()->whereIn('status', ['confirmed', 'checked_in'])->exists()) {
            return redirect()->route('guests.index')
                ->with('error', 'Cannot delete guest with active bookings.');
        }

        $guest->delete();

        return redirect()->route('guests.index')->with('success', 'Guest deleted successfully.');
    }
}

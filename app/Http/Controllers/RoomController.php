<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('property');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by property
        if ($request->filled('property_id')) {
            $query->where('property_id', $request->property_id);
        }

        // Filter by room type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $roomStatusSummary = (clone $query)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->all();

        $rooms = $query->latest('created_at')->paginate(10);

        return Inertia::render('rooms/Index', [
            'rooms' => $rooms,
            'properties' => Property::active()->get(['id', 'name']),
            'filters' => $request->only(['status', 'property_id', 'type']),
            'roomStatuses' => ['clean', 'occupied', 'vacant', 'maintenance'],
            'roomTypes' => Room::distinct('type')->pluck('type')->filter()->values(),
            'roomStatusSummary' => $roomStatusSummary,
        ]);
    }

    public function create()
    {
        return Inertia::render('rooms/Create', [
            'properties' => Property::active()->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'room_number' => 'required|string|max:10|unique:rooms,room_number,NULL,id,property_id,' . $request->property_id,
            'type' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1|max:10',
            'rate' => 'required|numeric|min:0',
            'status' => 'required|in:clean,occupied,vacant,maintenance',
            'description' => 'nullable|string|max:500',
            'active' => 'boolean',
        ]);

        Room::create($validated);

        return redirect()->route('rooms.index')->with('success', 'Room created successfully.');
    }

    public function show(Room $room)
    {
        $room->load(['property', 'bookings.guest', 'housekeepingTasks.staff']);

        return Inertia::render('rooms/Show', [
            'room' => $room,
        ]);
    }

    public function edit(Room $room)
    {
        return Inertia::render('rooms/Edit', [
            'room' => $room,
            'properties' => Property::active()->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'room_number' => 'required|string|max:10|unique:rooms,room_number,' . $room->id . ',id,property_id,' . $request->property_id,
            'type' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1|max:10',
            'rate' => 'required|numeric|min:0',
            'status' => 'required|in:clean,occupied,vacant,maintenance',
            'description' => 'nullable|string|max:500',
            'active' => 'boolean',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'Room deleted successfully.');
    }
}

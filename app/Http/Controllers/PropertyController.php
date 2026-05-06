<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PropertyController extends Controller
{
    public function index(Request $request)
    {
        $query = Property::query();

        // Filter by status
        if ($request->filled('active')) {
            $query->where('active', $request->active === 'true');
        }

        $properties = $query
            ->withCount('rooms')
            ->latest('created_at')
            ->paginate(10);

        return Inertia::render('properties/Index', [
            'properties' => $properties,
            'filters' => $request->only(['active']),
        ]);
    }

    public function create()
    {
        return Inertia::render('properties/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'total_rooms' => 'required|integer|min:1',
            'active' => 'boolean',
        ]);

        Property::create($validated);

        return redirect()->route('properties.index')->with('success', 'Property created successfully.');
    }

    public function show(Property $property)
    {
        $property->load(['rooms' => function ($query) {
            $query->select('id', 'property_id', 'room_number', 'type', 'capacity', 'status', 'rate');
        }]);

        $roomStatusSummary = $property->rooms()
            ->select('status')
            ->get()
            ->groupBy('status')
            ->map(fn ($group) => count($group))
            ->toArray();

        return Inertia::render('properties/Show', [
            'property' => $property,
            'roomCount' => $property->rooms->count(),
            'roomStatusSummary' => $roomStatusSummary,
        ]);
    }

    public function edit(Property $property)
    {
        return Inertia::render('properties/Edit', [
            'property' => $property,
        ]);
    }

    public function update(Request $request, Property $property)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'total_rooms' => 'required|integer|min:1',
            'active' => 'boolean',
        ]);

        $property->update($validated);

        return redirect()->route('properties.show', $property)->with('success', 'Property updated successfully.');
    }

    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Property deleted successfully.');
    }
}

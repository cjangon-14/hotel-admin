<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $query = Staff::with('property');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by property
        if ($request->filled('property_id')) {
            $query->where('property_id', $request->property_id);
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $staffStatusSummary = (clone $query)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->all();

        $staff = $query->latest('created_at')->paginate(10);

        return Inertia::render('staff/Index', [
            'staff' => $staff,
            'properties' => Property::active()->get(['id', 'name']),
            'filters' => $request->only(['status', 'property_id', 'role']),
            'staffStatuses' => ['active', 'inactive', 'on_leave', 'terminated'],
            'staffRoles' => Staff::distinct('role')->pluck('role')->filter()->values(),
            'staffStatusSummary' => $staffStatusSummary,
        ]);
    }

    public function create()
    {
        return Inertia::render('staff/Create', [
            'properties' => Property::active()->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:staff,email',
            'phone' => 'nullable|string|max:20',
            'role' => 'required|string|max:50',
            'status' => 'required|in:active,inactive,on_leave,terminated',
            'hire_date' => 'required|date|before_or_equal:today',
        ]);

        [$firstName, $lastName] = $this->splitFullName($validated['full_name']);

        Staff::create([
            'property_id' => $validated['property_id'],
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'status' => $validated['status'],
            'hire_date' => $validated['hire_date'],
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff member created successfully.');
    }

    public function show(Staff $staff)
    {
        $staff->load(['property', 'housekeepingTasks.room', 'schedules']);

        return Inertia::render('staff/Show', [
            'staff' => $staff,
        ]);
    }

    public function edit(Staff $staff)
    {
        $staff->load('property');

        return Inertia::render('staff/Edit', [
            'staff' => $staff,
            'properties' => Property::active()->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'property_id' => 'required|exists:properties,id',
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:staff,email,' . $staff->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|string|max:50',
            'status' => 'required|in:active,inactive,on_leave,terminated',
            'hire_date' => 'required|date|before_or_equal:today',
        ]);

        [$firstName, $lastName] = $this->splitFullName($validated['full_name']);

        $staff->update([
            'property_id' => $validated['property_id'],
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'status' => $validated['status'],
            'hire_date' => $validated['hire_date'],
        ]);

        return redirect()->route('staff.index')->with('success', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();

        return redirect()->route('staff.index')->with('success', 'Staff member deleted successfully.');
    }

    protected function splitFullName(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName));

        if (!$parts || count($parts) === 0) {
            return ['', ''];
        }

        if (count($parts) === 1) {
            return [$parts[0], ''];
        }

        $lastName = array_pop($parts);
        $firstName = implode(' ', $parts);

        return [$firstName, $lastName];
    }
}


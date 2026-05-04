<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\StaffSchedule;
use Illuminate\Http\Request;
use Inertia\Inertia;

class StaffScheduleController extends Controller
{
    /**
     * Store a newly created schedule in storage.
     */
    public function store(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'day_of_week' => 'required|integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ]);

        // Check if schedule for this day already exists
        $existing = StaffSchedule::where('staff_id', $staff->id)
            ->where('day_of_week', $validated['day_of_week'])
            ->first();

        if ($existing) {
            $existing->update($validated);
            $message = 'Schedule updated successfully.';
        } else {
            $validated['staff_id'] = $staff->id;
            StaffSchedule::create($validated);
            $message = 'Schedule created successfully.';
        }

        return redirect()->route('staff.show', $staff)->with('success', $message);
    }

    /**
     * Update the specified schedule in storage.
     */
    public function update(Request $request, Staff $staff, StaffSchedule $schedule)
    {
        // Verify the schedule belongs to this staff member
        if ($schedule->staff_id !== $staff->id) {
            abort(403);
        }

        $validated = $request->validate([
            'day_of_week' => 'required|integer|between:0,6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ]);

        $schedule->update($validated);

        return redirect()->route('staff.show', $staff)->with('success', 'Schedule updated successfully.');
    }

    /**
     * Remove the specified schedule from storage.
     */
    public function destroy(Staff $staff, StaffSchedule $schedule)
    {
        // Verify the schedule belongs to this staff member
        if ($schedule->staff_id !== $staff->id) {
            abort(403);
        }

        $schedule->delete();

        return redirect()->route('staff.show', $staff)->with('success', 'Schedule deleted successfully.');
    }
}

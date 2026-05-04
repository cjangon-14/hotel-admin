<?php

namespace App\Http\Controllers;

use App\Models\HousekeepingTask;
use App\Models\Room;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class HousekeepingController extends Controller
{
    public function index(Request $request)
    {
        $query = HousekeepingTask::with(['room.property', 'staff']);

        $globalStatusSummary = HousekeepingTask::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->all();

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by room
        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        // Filter by staff
        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        // Filter by task type
        if ($request->filled('task_type')) {
            $query->where('task_type', $request->task_type);
        }

        $taskStatusSummary = (clone $query)
            ->select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->all();

        $prioritySummary = (clone $query)
            ->select('priority', DB::raw('count(*) as count'))
            ->groupBy('priority')
            ->pluck('count', 'priority')
            ->all();

        $tasks = $query->latest('created_at')->paginate(10);

        return Inertia::render('housekeeping/Index', [
            'tasks' => $tasks,
            'rooms' => Room::with('property')->active()->get(['id', 'room_number', 'property_id']),
            'staff' => Staff::housekeeping()->active()->get(['id', 'first_name', 'last_name']),
            'filters' => $request->only(['status', 'priority', 'room_id', 'staff_id', 'task_type']),
            'taskStatuses' => ['pending', 'in_progress', 'completed'],
            'taskPriorities' => ['low', 'medium', 'high', 'urgent'],
            'taskTypes' => HousekeepingTask::distinct('task_type')->pluck('task_type')->filter()->values(),
            'taskStatusSummary' => $globalStatusSummary,
            'prioritySummary' => $prioritySummary,
        ]);
    }

    public function create()
    {
        return Inertia::render('housekeeping/Create', [
            'rooms' => Room::with('property')->active()->get(['id', 'room_number', 'property_id']),
            'staff' => Staff::housekeeping()->active()->get(['id', 'first_name', 'last_name']),
            'taskPriorities' => ['low', 'medium', 'high', 'urgent'],
            'taskTypes' => ['cleaning', 'maintenance', 'repair', 'inspection', 'other'],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'staff_id' => [
                'nullable',
                Rule::exists('staff', 'id')->where(fn ($query) => $query->where('role', 'housekeeping')),
            ],
            'task_type' => 'required|string|max:50',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed',
            'description' => 'nullable|string|max:1000',
        ]);

        HousekeepingTask::create($validated);

        return redirect()->route('housekeeping.index')->with('success', 'Housekeeping task created successfully.');
    }

    public function show(HousekeepingTask $housekeeping)
    {
        $housekeeping->load(['room.property', 'staff']);

        return Inertia::render('housekeeping/Show', [
            'task' => $housekeeping,
        ]);
    }

    public function edit(HousekeepingTask $housekeeping)
    {
        $housekeeping->load(['room.property', 'staff']);

        return Inertia::render('housekeeping/Edit', [
            'task' => $housekeeping,
            'rooms' => Room::with('property')->active()->get(['id', 'room_number', 'property_id']),
            'staff' => Staff::housekeeping()->active()->get(['id', 'first_name', 'last_name']),
            'taskPriorities' => ['low', 'medium', 'high', 'urgent'],
            'taskTypes' => ['cleaning', 'maintenance', 'repair', 'inspection', 'other'],
            'taskStatuses' => ['pending', 'in_progress', 'completed'],
        ]);
    }

    public function update(Request $request, HousekeepingTask $housekeeping)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'staff_id' => [
                'nullable',
                Rule::exists('staff', 'id')->where(fn ($query) => $query->where('role', 'housekeeping')),
            ],
            'task_type' => 'required|string|max:50',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,completed',
            'description' => 'nullable|string|max:1000',
            'completed_at' => 'nullable|date_format:Y-m-d H:i',
        ]);

        // Auto-set completed_at when status is completed
        // Use empty() or !isset() to safely check the key
        if ($validated['status'] === 'completed' && empty($validated['completed_at'])) {
            $validated['completed_at'] = now();
        } elseif ($validated['status'] !== 'completed') {
            $validated['completed_at'] = null;
        }

        $housekeeping->update($validated);

        return redirect()->route('housekeeping.index')->with('success', 'Housekeeping task updated successfully.');
    }

    public function destroy(HousekeepingTask $housekeeping)
    {
        $housekeeping->delete();

        return redirect()->route('housekeeping.index')->with('success', 'Housekeeping task deleted successfully.');
    }
}

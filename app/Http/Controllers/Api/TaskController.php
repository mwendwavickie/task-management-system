<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    /**
     * Get list of tasks with optional status filter
     */
    public function index(Request $request): JsonResponse
    {
        $query = Task::query();
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $tasks = $query->orderByRaw("
            CASE priority 
                WHEN 'high' THEN 1
                WHEN 'medium' THEN 2
                WHEN 'low' THEN 3
            END
        ")->orderBy('due_date', 'asc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $tasks,
            'count' => $tasks->count()
        ]);
    }

    /**
     * Create a new task
     */
    public function store(Request $request): JsonResponse
    {
        // Debug: Log incoming request
        \Log::info('Task creation attempt', $request->all());
        
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'due_date' => 'required|date|after_or_equal:today',
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        // Check for duplicate
        $existingTask = Task::where('title', $request->title)
            ->where('due_date', $request->due_date)
            ->exists();
            
        if ($existingTask) {
            return response()->json([
                'success' => false,
                'message' => 'A task with this title already exists for the specified due date'
            ], 409);
        }
        
        $task = Task::create([
            'title' => $request->title,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
            'status' => 'pending'
        ]);
        
        return response()->json([
            'success' => true,
            'data' => $task,
            'message' => 'Task created successfully'
        ], 201);
    }

    /**
     * Update task status
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $task = Task::find($id);
        
        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }
        
        $validator = Validator::make($request->all(), [
            'status' => ['required', Rule::in(['pending', 'in_progress', 'done'])]
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $newStatus = $request->status;
        
        // Check if status transition is valid
        if (!$task->canTransitionTo($newStatus)) {
            return response()->json([
                'success' => false,
                'message' => "Invalid status transition from {$task->status} to {$newStatus}"
            ], 422);
        }
        
        $task->status = $newStatus;
        $task->save();
        
        return response()->json([
            'success' => true,
            'data' => $task,
            'message' => 'Task status updated successfully'
        ]);
    }

    /**
     * Delete a task
     */
    public function destroy($id): JsonResponse
    {
        $task = Task::find($id);
        
        if (!$task) {
            return response()->json([
                'success' => false,
                'message' => 'Task not found'
            ], 404);
        }
        
        if ($task->status !== 'done') {
            return response()->json([
                'success' => false,
                'message' => 'Only completed (done) tasks can be deleted'
            ], 403);
        }
        
        $task->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ]);
    }

    /**
     * Daily report
     */
    public function dailyReport(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'date' => 'required|date_format:Y-m-d'
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        $date = $request->date;
        
        $tasks = Task::whereDate('created_at', $date)->get();
        
        $summary = [
            'high' => ['pending' => 0, 'in_progress' => 0, 'done' => 0],
            'medium' => ['pending' => 0, 'in_progress' => 0, 'done' => 0],
            'low' => ['pending' => 0, 'in_progress' => 0, 'done' => 0]
        ];
        
        foreach ($tasks as $task) {
            $summary[$task->priority][$task->status]++;
        }
        
        return response()->json([
            'success' => true,
            'date' => $date,
            'summary' => $summary,
            'total_tasks' => $tasks->count()
        ]);
    }
}
<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test creating a task
     */
    public function test_can_create_task()
    {
        $taskData = [
            'title' => 'Test Task',
            'due_date' => now()->addDays(1)->format('Y-m-d'),
            'priority' => 'high'
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
                 ->assertJsonStructure([
                     'success',
                     'data' => ['id', 'title', 'due_date', 'priority', 'status']
                 ]);
        
        $this->assertDatabaseHas('tasks', ['title' => 'Test Task']);
    }

    /**
     * Test duplicate task validation
     */
    public function test_cannot_create_duplicate_task_same_date()
    {
        $taskData = [
            'title' => 'Duplicate Task',
            'due_date' => now()->format('Y-m-d'),
            'priority' => 'high'
        ];

        // Create first task
        $this->postJson('/api/tasks', $taskData);
        
        // Try to create duplicate
        $response = $this->postJson('/api/tasks', $taskData);
        
        $response->assertStatus(409)
                 ->assertJson([
                     'success' => false,
                     'message' => 'A task with this title already exists for the specified due date'
                 ]);
    }

    /**
     * Test status transition
     */
    public function test_status_transition_works_correctly()
    {
        $task = Task::create([
            'title' => 'Status Test',
            'due_date' => now(),
            'priority' => 'medium',
            'status' => 'pending'
        ]);

        // Transition to in_progress
        $response = $this->patchJson("/api/tasks/{$task->id}/status", [
            'status' => 'in_progress'
        ]);
        
        $response->assertStatus(200);
        $this->assertEquals('in_progress', $task->fresh()->status);
        
        // Transition to done
        $response = $this->patchJson("/api/tasks/{$task->id}/status", [
            'status' => 'done'
        ]);
        
        $response->assertStatus(200);
        $this->assertEquals('done', $task->fresh()->status);
    }

    /**
     * Test invalid status transition
     */
    public function test_cannot_skip_status()
    {
        $task = Task::create([
            'title' => 'Skip Test',
            'due_date' => now(),
            'priority' => 'low',
            'status' => 'pending'
        ]);

        // Try to skip to done
        $response = $this->patchJson("/api/tasks/{$task->id}/status", [
            'status' => 'done'
        ]);
        
        $response->assertStatus(422)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Invalid status transition from pending to done'
                 ]);
    }

    /**
     * Test delete only done tasks
     */
    public function test_can_only_delete_done_tasks()
    {
        $pendingTask = Task::create([
            'title' => 'Pending Task',
            'due_date' => now(),
            'priority' => 'low',
            'status' => 'pending'
        ]);

        // Try to delete pending task
        $response = $this->deleteJson("/api/tasks/{$pendingTask->id}");
        $response->assertStatus(403);
        
        $doneTask = Task::create([
            'title' => 'Done Task',
            'due_date' => now(),
            'priority' => 'low',
            'status' => 'done'
        ]);
        
        // Delete done task
        $response = $this->deleteJson("/api/tasks/{$doneTask->id}");
        $response->assertStatus(200);
        $this->assertDatabaseMissing('tasks', ['id' => $doneTask->id]);
    }

    /**
     * Test daily report
     */
    public function test_daily_report_returns_correct_counts()
    {
        $date = now()->format('Y-m-d');
        
        Task::create([
            'title' => 'Task 1',
            'due_date' => $date,
            'priority' => 'high',
            'status' => 'pending',
            'created_at' => $date
        ]);
        
        Task::create([
            'title' => 'Task 2',
            'due_date' => $date,
            'priority' => 'high',
            'status' => 'in_progress',
            'created_at' => $date
        ]);
        
        Task::create([
            'title' => 'Task 3',
            'due_date' => $date,
            'priority' => 'medium',
            'status' => 'done',
            'created_at' => $date
        ]);
        
        $response = $this->getJson("/api/tasks/report?date={$date}");
        
        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'date' => $date,
                     'summary' => [
                         'high' => ['pending' => 1, 'in_progress' => 1, 'done' => 0],
                         'medium' => ['pending' => 0, 'in_progress' => 0, 'done' => 1],
                         'low' => ['pending' => 0, 'in_progress' => 0, 'done' => 0]
                     ]
                 ]);
    }
}
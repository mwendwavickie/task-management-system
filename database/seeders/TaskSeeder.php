<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates sample tasks for testing
     */
    public function run()
    {
        $tasks = [
            [
                'title' => 'Complete project documentation',
                'due_date' => now()->addDays(2),
                'priority' => 'high',
                'status' => 'pending'
            ],
            [
                'title' => 'Review pull requests',
                'due_date' => now()->addDays(1),
                'priority' => 'medium',
                'status' => 'in_progress'
            ],
            [
                'title' => 'Fix critical bug',
                'due_date' => now(),
                'priority' => 'high',
                'status' => 'pending'
            ],
            [
                'title' => 'Update dependencies',
                'due_date' => now()->addDays(3),
                'priority' => 'low',
                'status' => 'done'
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
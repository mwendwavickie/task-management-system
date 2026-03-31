<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTasksTable extends Migration
{
    /**
     * Run the migrations.
     * Creates tasks table with all required fields
     */
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('title'); // Task title
            $table->date('due_date'); // Due date for the task
            $table->enum('priority', ['low', 'medium', 'high']); // Priority level
            $table->enum('status', ['pending', 'in_progress', 'done'])->default('pending'); // Task status
            $table->timestamps(); // created_at and updated_at columns
            
            // Composite unique constraint: same title cannot have same due_date
            $table->unique(['title', 'due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('tasks');
    }
}
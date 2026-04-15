<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_all_tasks(): void
    {
        Task::factory()->count(3)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'description', 'status', 'status_label', 'created_at', 'updated_at']
                ]
            ])
            ->assertJsonCount(3, 'data');
    }

    public function test_can_create_task(): void
    {
        $taskData = [
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'pending'
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJsonFragment(['title' => 'Test Task']);

        $this->assertDatabaseHas('tasks', ['title' => 'Test Task']);
    }

    public function test_create_task_defaults_to_pending_status(): void
    {
        $taskData = [
            'title' => 'Test Task',
            'description' => 'Test Description'
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJsonFragment(['status' => 'pending']);
    }

    public function test_create_task_requires_title(): void
    {
        $taskData = [
            'description' => 'Test Description'
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_create_task_validates_title_max_length(): void
    {
        $taskData = [
            'title' => str_repeat('a', 256)
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    public function test_create_task_validates_status_values(): void
    {
        $taskData = [
            'title' => 'Test Task',
            'status' => 'invalid_status'
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    public function test_can_show_single_task(): void
    {
        $task = Task::factory()->create(['title' => 'Test Task']);

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Test Task']);
    }

    public function test_can_update_task(): void
    {
        $task = Task::factory()->create();

        $updateData = [
            'title' => 'Updated Title',
            'status' => 'in_progress'
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Updated Title', 'status' => 'in_progress']);

        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'title' => 'Updated Title']);
    }

    public function test_can_update_task_status_only(): void
    {
        $task = Task::factory()->create(['status' => 'pending']);

        $response = $this->putJson("/api/tasks/{$task->id}", ['status' => 'completed']);

        $response->assertStatus(200)
            ->assertJsonFragment(['status' => 'completed']);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(204);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_can_filter_tasks_by_status(): void
    {
        Task::factory()->create(['status' => 'pending', 'title' => 'Pending Task']);
        Task::factory()->create(['status' => 'in_progress', 'title' => 'In Progress Task']);
        Task::factory()->create(['status' => 'completed', 'title' => 'Completed Task']);

        $response = $this->getJson('/api/tasks/filter/pending');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['title' => 'Pending Task']);
    }

    public function test_can_get_task_statistics(): void
    {
        Task::factory()->count(2)->create(['status' => 'pending']);
        Task::factory()->count(3)->create(['status' => 'in_progress']);
        Task::factory()->count(1)->create(['status' => 'completed']);

        $response = $this->getJson('/api/tasks/stats');

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'total' => 6,
                    'pending' => 2,
                    'in_progress' => 3,
                    'completed' => 1
                ]
            ]);
    }

    public function test_returns_empty_array_for_invalid_status_filter(): void
    {
        $response = $this->getJson('/api/tasks/filter/invalid_status');

        $response->assertStatus(200)
            ->assertJson(['data' => []]);
    }

    public function test_tasks_are_ordered_by_created_at_descending(): void
    {
        $oldTask = Task::factory()->create(['created_at' => now()->subDays(2)]);
        $newTask = Task::factory()->create(['created_at' => now()]);
        $middleTask = Task::factory()->create(['created_at' => now()->subDay()]);

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200);

        $data = $response->json('data');
        $this->assertEquals($newTask->id, $data[0]['id']);
        $this->assertEquals($middleTask->id, $data[1]['id']);
        $this->assertEquals($oldTask->id, $data[2]['id']);
    }
}

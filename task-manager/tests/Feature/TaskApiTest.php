<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskApiTest extends TestCase
{

    use RefreshDatabase;

    protected function authenticate()
    {
        $user = User::factory()->create();
        $token = $user->createToken('task-manager-token')->plainTextToken;
        return ['Authorization' => "Bearer $token"];
    }

    public function test_user_can_create_task()
    {
        $headers = $this->authenticate();

        $response = $this->postJson('/api/tasks', [
            'title' => 'Test Task',
            'description' => 'Task description',
            'status' => 'todo'
        ], $headers);

        $response->assertStatus(201)
            ->assertJson(['message' => 'Task created successfully']);

        $this->assertDatabaseHas('tasks', ['title' => 'Test Task']);
    }

    public function test_user_can_get_tasks_list()
    {
        $headers = $this->authenticate();
        Task::factory()->count(3)->create();

        $response = $this->getJson('/api/tasks', $headers);

        $response->assertStatus(200)
            ->assertJsonStructure(['data']);
    }

    public function test_user_can_update_task()
    {
        $headers = $this->authenticate();
        $task = Task::factory()->create();

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status' => 'done'
        ], $headers);

        $response->assertStatus(200)
            ->assertJsonFragment(['status' => 'done']);
    }

    public function test_user_can_delete_task()
    {
        $headers = $this->authenticate();
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}", [], $headers);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Task deleted successfully']);
    }

    public function test_cannot_access_tasks_without_token()
    {
        $response = $this->getJson('/api/tasks');
        $response->assertStatus(401);
    }
}

<?php

namespace Tests\Unit;

use App\Models\Task;
use PHPUnit\Framework\TestCase;

class TaskModelTest extends TestCase
{
    public function test_status_constants_exist(): void
    {
        $this->assertEquals('pending', Task::STATUS_PENDING);
        $this->assertEquals('in_progress', Task::STATUS_IN_PROGRESS);
        $this->assertEquals('completed', Task::STATUS_COMPLETED);
    }

    public function test_statuses_array_contains_all_statuses(): void
    {
        $expectedStatuses = ['pending', 'in_progress', 'completed'];
        $this->assertEquals($expectedStatuses, Task::STATUSES);
    }

    public function test_fillable_attributes(): void
    {
        $task = new Task();
        $this->assertEquals(['title', 'description', 'status'], $task->getFillable());
    }

    public function test_casts_include_timestamps(): void
    {
        $task = new Task();
        $casts = $task->getCasts();
        $this->assertArrayHasKey('created_at', $casts);
        $this->assertArrayHasKey('updated_at', $casts);
    }
}

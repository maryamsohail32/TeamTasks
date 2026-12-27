<?php

namespace Tests\Unit;

use App\Support\TaskPriority;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class TaskPriorityTest extends TestCase
{
    public function test_unfinished_past_due_task_is_overdue(): void
    {
        $today = new DateTimeImmutable('2026-12-27');
        $this->assertTrue(TaskPriority::isOverdue('2026-12-26', false, $today));
    }

    public function test_completed_task_is_never_overdue(): void
    {
        $today = new DateTimeImmutable('2026-12-27');
        $this->assertFalse(TaskPriority::isOverdue('2026-12-26', true, $today));
    }

    public function test_task_due_today_is_not_overdue_yet(): void
    {
        $today = new DateTimeImmutable('2026-12-27');
        $this->assertFalse(TaskPriority::isOverdue('2026-12-27', false, $today));
    }

    public function test_priority_rank_orders_high_first(): void
    {
        $this->assertLessThan(TaskPriority::rank('low'), TaskPriority::rank('high'));
        $this->assertSame(3, TaskPriority::rank('urgent'));
    }
}

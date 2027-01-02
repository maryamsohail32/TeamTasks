<?php

namespace Tests\Unit;

use App\Support\TaskPriority;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class TaskPriorityPaddedTest extends TestCase
{
    public function test_padded_priority_ranks_like_its_real_value(): void
    {
        $this->assertSame(0, TaskPriority::rank(' High '));
        $this->assertSame(2, TaskPriority::rank(' low'));
        $this->assertSame(3, TaskPriority::rank('urgent'));
        $this->assertSame(3, TaskPriority::rank(null));
    }

    public function test_completed_task_is_never_overdue(): void
    {
        $today = new DateTimeImmutable('2027-01-02');
        $this->assertFalse(TaskPriority::isOverdue('2027-01-01', true, $today));
        $this->assertTrue(TaskPriority::isOverdue('2027-01-01', false, $today));
        $this->assertFalse(TaskPriority::isOverdue(null, false, $today));
    }
}

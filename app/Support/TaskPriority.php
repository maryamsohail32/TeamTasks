<?php

namespace App\Support;

use DateTimeImmutable;

/**
 * Small, framework-free helpers for ordering team tasks.
 */
final class TaskPriority
{
    /**
     * A task is overdue only when it is unfinished and its due date
     * has passed; completed tasks should never be flagged as late.
     */
    public static function isOverdue(?string $dueDate, bool $completed, ?DateTimeImmutable $today = null): bool
    {
        if ($completed || $dueDate === null || $dueDate === '') {
            return false;
        }

        $today ??= new DateTimeImmutable('today');
        $due = DateTimeImmutable::createFromFormat('Y-m-d', $dueDate);

        return $due !== false && $due < $today;
    }

    /** Lower numbers sort first: high, medium, low, then anything unknown. */
    public static function rank(?string $priority): int
    {
        return match (strtolower(trim((string) $priority))) {
            'high' => 0,
            'medium' => 1,
            'low' => 2,
            default => 3,
        };
    }
}

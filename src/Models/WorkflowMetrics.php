<?php

declare(strict_types=1);

namespace Administrate\Models;

class WorkflowMetrics extends BaseModel
{
    public readonly ?int $executions_count;
    public readonly ?int $success_count;
    public readonly ?int $failure_count;
    public readonly ?float $success_rate;
    public readonly ?float $time_saved_minutes;
}

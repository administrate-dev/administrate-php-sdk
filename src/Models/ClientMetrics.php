<?php

declare(strict_types=1);

namespace Administrate\Models;

class ClientMetrics extends BaseModel
{
    public readonly ?int $executions_count;
    public readonly ?float $success_rate;
    public readonly ?int $failure_count;
    public readonly ?float $time_saved_minutes;
}

<?php

declare(strict_types=1);

namespace Administrate\Models;

class InstanceMetrics extends BaseModel
{
    public readonly ?int $executions_count;
    public readonly ?float $success_rate;
}

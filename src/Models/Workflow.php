<?php

declare(strict_types=1);

namespace Administrate\Models;

class Workflow extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $instance_id;
    public readonly ?string $instance_name;
    public readonly ?string $company_id;
    public readonly ?string $company_name;
    public readonly ?string $external_workflow_id;
    public readonly ?string $name;
    public readonly ?bool $is_active;
    public readonly ?int $minutes_saved_per_success;
    public readonly ?int $minutes_saved_per_failure;
    public readonly ?string $created_at;
    public readonly ?string $updated_at;
    public readonly ?WorkflowMetrics $metrics;
}

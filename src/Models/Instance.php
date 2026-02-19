<?php

declare(strict_types=1);

namespace Administrate\Models;

class Instance extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $service_type;
    public readonly ?string $company_id;
    public readonly ?string $company_name;
    public readonly ?string $name;
    public readonly ?string $base_url;
    public readonly ?int $workflows_count;
    public readonly ?string $sync_status;
    public readonly ?string $last_synced_at;
    public readonly ?string $last_workflows_synced_at;
    public readonly ?string $last_executions_synced_at;
    public readonly ?string $last_sync_error;
    public readonly ?string $created_at;
    public readonly ?string $updated_at;
    public readonly ?InstanceMetrics $metrics;
}

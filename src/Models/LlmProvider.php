<?php

declare(strict_types=1);

namespace Administrate\Models;

class LlmProvider extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $name;
    public readonly ?string $provider_type;
    public readonly ?string $organization_id;
    public readonly ?int $projects_count;
    public readonly ?string $sync_status;
    public readonly ?string $last_synced_at;
    public readonly ?string $last_sync_error;
    public readonly ?string $created_at;
    public readonly ?string $updated_at;
    public readonly ?LlmProviderMetrics $metrics;
}

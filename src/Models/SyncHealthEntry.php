<?php

declare(strict_types=1);

namespace Administrate\Models;

class SyncHealthEntry extends BaseModel
{
    public readonly ?string $instance_id;
    public readonly ?string $instance_name;
    public readonly ?string $client_id;
    public readonly ?string $client_name;
    public readonly ?string $sync_status;
    public readonly ?string $last_sync_error;
    public readonly ?SyncHealthSyncInfo $workflows;
    public readonly ?SyncHealthSyncInfo $executions;
}

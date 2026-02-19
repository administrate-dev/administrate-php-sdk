<?php

declare(strict_types=1);

namespace Administrate\Models;

class SyncRun extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $instance_id;
    public readonly ?string $instance_name;
    public readonly ?string $sync_type;
    public readonly ?string $status;
    public readonly ?string $started_at;
    public readonly ?string $finished_at;
    public readonly ?float $duration_seconds;
    public readonly ?int $records_created;
    public readonly ?int $records_updated;
    public readonly ?string $error_message;
    public readonly ?string $created_at;
}

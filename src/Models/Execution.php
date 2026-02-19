<?php

declare(strict_types=1);

namespace Administrate\Models;

class Execution extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $workflow_id;
    public readonly ?string $workflow_name;
    public readonly ?string $instance_id;
    public readonly ?string $instance_name;
    public readonly ?string $client_id;
    public readonly ?string $client_name;
    public readonly ?string $external_execution_id;
    public readonly ?string $status;
    public readonly ?string $started_at;
    public readonly ?string $finished_at;
    public readonly ?int $duration_ms;
    public readonly ?float $duration_seconds;
    public readonly ?string $error_category;
    public readonly ?string $error_message;
    public readonly mixed $error_payload;
    public readonly ?string $created_at;
}

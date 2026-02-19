<?php

declare(strict_types=1);

namespace Administrate\Models;

class Client extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $name;
    public readonly ?string $code;
    public readonly ?string $notes;
    public readonly ?string $timezone;
    public readonly ?string $effective_timezone;
    public readonly ?string $contact_first_name;
    public readonly ?string $contact_last_name;
    public readonly ?string $contact_email;
    public readonly ?string $contact_phone;
    public readonly ?int $n8n_instances_count;
    public readonly ?string $created_at;
    public readonly ?string $updated_at;
    public readonly ?ClientMetrics $metrics;
}

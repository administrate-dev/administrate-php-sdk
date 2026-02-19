<?php

declare(strict_types=1);

namespace Administrate\Models;

class Webhook extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $url;
    public readonly ?string $description;
    public readonly ?array $events;
    public readonly ?bool $enabled;
    public readonly ?int $consecutive_failures;
    public readonly ?string $last_triggered_at;
    public readonly ?string $secret;
    public readonly ?string $created_at;
    public readonly ?string $updated_at;
}

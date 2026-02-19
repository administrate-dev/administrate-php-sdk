<?php

declare(strict_types=1);

namespace Administrate\Models;

class ApiToken extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $name;
    public readonly ?string $permission;
    public readonly ?string $permission_label;
    public readonly ?string $token_hint;
    public readonly ?array $ip_allowlist;
    public readonly ?string $last_used_at;
    public readonly ?string $expires_at;
    public readonly ?bool $revoked;
    public readonly ?bool $active;
    public readonly ?string $token;
    public readonly ?string $created_at;
    public readonly ?string $updated_at;
    public readonly ?ApiTokenCreatedBy $created_by;
}

<?php

declare(strict_types=1);

namespace Administrate\Models;

class TokenInfo extends BaseModel
{
    public readonly ?string $name;
    public readonly ?string $permission;
    public readonly ?string $expires_at;
}

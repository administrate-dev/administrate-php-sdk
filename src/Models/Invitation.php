<?php

declare(strict_types=1);

namespace Administrate\Models;

class Invitation extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $email;
    public readonly ?string $role;
    public readonly ?string $expires_at;
    public readonly ?string $created_at;
}

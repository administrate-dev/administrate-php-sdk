<?php

declare(strict_types=1);

namespace Administrate\Models;

class User extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $email;
    public readonly ?string $name;
    public readonly ?string $first_name;
    public readonly ?string $last_name;
    public readonly ?string $phone;
    public readonly ?string $timezone;
    public readonly ?string $avatar_url;
    public readonly ?string $role;
    public readonly ?string $joined_at;
}

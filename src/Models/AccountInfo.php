<?php

declare(strict_types=1);

namespace Administrate\Models;

class AccountInfo extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $name;
    public readonly ?string $plan;
}

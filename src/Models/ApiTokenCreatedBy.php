<?php

declare(strict_types=1);

namespace Administrate\Models;

class ApiTokenCreatedBy extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $name;
}

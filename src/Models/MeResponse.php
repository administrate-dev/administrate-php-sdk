<?php

declare(strict_types=1);

namespace Administrate\Models;

class MeResponse extends BaseModel
{
    public readonly ?TokenInfo $token;
    public readonly ?AccountInfo $account;
}

<?php

declare(strict_types=1);

namespace Administrate\Models;

class SyncHealthSyncInfo extends BaseModel
{
    public readonly ?string $last_synced_at;
    public readonly ?SyncRun $last_run;
}

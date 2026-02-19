<?php

declare(strict_types=1);

namespace Administrate\Models;

class PaginationMeta extends BaseModel
{
    public readonly ?int $page;
    public readonly ?int $per_page;
    public readonly ?int $total;
    public readonly ?int $total_pages;
    public readonly ?bool $has_more;
}

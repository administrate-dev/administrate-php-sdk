<?php

declare(strict_types=1);

namespace Administrate\Models;

use Administrate\ArrayOf;

class LlmCostSummaryData extends BaseModel
{
    public readonly ?LlmCostSummary $summary;

    /** @var LlmCostByProvider[] */
    #[ArrayOf(LlmCostByProvider::class)]
    public readonly ?array $providers;

    /** @var LlmCostModel[] */
    #[ArrayOf(LlmCostModel::class)]
    public readonly ?array $models;

    /** @var LlmCostDaily[] */
    #[ArrayOf(LlmCostDaily::class)]
    public readonly ?array $daily;
}

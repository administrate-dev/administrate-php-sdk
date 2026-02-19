<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\Models\LlmCostByClient;
use Administrate\Models\LlmCostByClientResponse;
use Administrate\Models\LlmCostByProvider;
use Administrate\Models\LlmCostByProviderResponse;
use Administrate\Models\LlmCostSummaryData;
use Administrate\Models\LlmCostSummaryMeta;
use Administrate\Models\LlmCostSummaryResponse;

class LlmCostsResource extends BaseResource
{
    public function summary(?string $startDate = null, ?string $endDate = null): LlmCostSummaryResponse
    {
        $response = $this->transport->get('llm_costs', $this->dateParams($startDate, $endDate));
        $body = $this->decodeResponse($response);

        return new LlmCostSummaryResponse(
            data: new LlmCostSummaryData($body['data']),
            meta: new LlmCostSummaryMeta($body['meta'] ?? []),
        );
    }

    public function byClient(?string $startDate = null, ?string $endDate = null): LlmCostByClientResponse
    {
        $response = $this->transport->get('llm_costs/by_client', $this->dateParams($startDate, $endDate));
        $body = $this->decodeResponse($response);

        return new LlmCostByClientResponse(
            data: array_map(
                fn(array $item) => new LlmCostByClient($item),
                $body['data'] ?? [],
            ),
            meta: new LlmCostSummaryMeta($body['meta'] ?? []),
        );
    }

    public function byProvider(?string $startDate = null, ?string $endDate = null): LlmCostByProviderResponse
    {
        $response = $this->transport->get('llm_costs/by_provider', $this->dateParams($startDate, $endDate));
        $body = $this->decodeResponse($response);

        return new LlmCostByProviderResponse(
            data: array_map(
                fn(array $item) => new LlmCostByProvider($item),
                $body['data'] ?? [],
            ),
            meta: new LlmCostSummaryMeta($body['meta'] ?? []),
        );
    }

    private function dateParams(?string $startDate, ?string $endDate): array
    {
        $params = [];
        if ($startDate !== null) $params['start_date'] = $startDate;
        if ($endDate !== null) $params['end_date'] = $endDate;
        return $params;
    }
}

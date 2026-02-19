<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\LlmProvider;

class LlmProvidersResource extends BaseResource
{
    /**
     * @return CursorIterator<LlmProvider>
     */
    public function list(?int $page = null, ?int $perPage = null): CursorIterator
    {
        $params = [];
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;

        return $this->listResource('llm_providers', LlmProvider::class, $params);
    }

    public function get(string $providerId): LlmProvider
    {
        return $this->getRequest("llm_providers/{$providerId}", LlmProvider::class);
    }

    public function create(
        string $name,
        string $providerType,
        string $apiKey,
        ?string $organizationId = null,
        ?array $config = null,
    ): LlmProvider {
        $body = [
            'name' => $name,
            'provider_type' => $providerType,
            'api_key' => $apiKey,
        ];
        if ($organizationId !== null) $body['organization_id'] = $organizationId;
        if ($config !== null) $body['config'] = $config;

        return $this->postRequest('llm_providers', LlmProvider::class, $body);
    }

    public function update(
        string $providerId,
        ?string $name = null,
        ?string $apiKey = null,
        ?string $organizationId = null,
        ?array $config = null,
    ): LlmProvider {
        $body = [];
        if ($name !== null) $body['name'] = $name;
        if ($apiKey !== null) $body['api_key'] = $apiKey;
        if ($organizationId !== null) $body['organization_id'] = $organizationId;
        if ($config !== null) $body['config'] = $config;

        return $this->patchRequest("llm_providers/{$providerId}", LlmProvider::class, $body);
    }

    public function delete(string $providerId): void
    {
        $this->deleteRequest("llm_providers/{$providerId}");
    }

    public function sync(string $providerId): void
    {
        $this->transport->post("llm_providers/{$providerId}/sync");
    }
}

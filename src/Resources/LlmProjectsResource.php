<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\LlmProject;

class LlmProjectsResource extends BaseResource
{
    /**
     * @return CursorIterator<LlmProject>
     */
    public function list(string $providerId, ?int $page = null, ?int $perPage = null): CursorIterator
    {
        $params = [];
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;

        return $this->listResource("llm_providers/{$providerId}/projects", LlmProject::class, $params);
    }

    public function update(string $providerId, string $projectId, ?string $clientId = null): LlmProject
    {
        $body = [];
        if ($clientId !== null) $body['client_id'] = $clientId;

        return $this->patchRequest(
            "llm_providers/{$providerId}/projects/{$projectId}",
            LlmProject::class,
            $body,
        );
    }
}

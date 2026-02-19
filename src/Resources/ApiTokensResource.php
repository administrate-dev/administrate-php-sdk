<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\ApiToken;

class ApiTokensResource extends BaseResource
{
    /**
     * @return CursorIterator<ApiToken>
     */
    public function list(?int $page = null, ?int $perPage = null): CursorIterator
    {
        $params = [];
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;

        return $this->listResource('api_tokens', ApiToken::class, $params);
    }

    public function get(string $tokenId): ApiToken
    {
        return $this->getRequest("api_tokens/{$tokenId}", ApiToken::class);
    }

    public function create(
        string $name,
        ?string $permission = null,
        ?array $ipAllowlist = null,
        ?string $expiresIn = null,
    ): ApiToken {
        $body = ['name' => $name];
        if ($permission !== null) $body['permission'] = $permission;
        if ($ipAllowlist !== null) $body['ip_allowlist'] = $ipAllowlist;
        if ($expiresIn !== null) $body['expires_in'] = $expiresIn;

        return $this->postRequest('api_tokens', ApiToken::class, $body);
    }

    public function update(
        string $tokenId,
        ?string $name = null,
        ?array $ipAllowlist = null,
    ): ApiToken {
        $body = [];
        if ($name !== null) $body['name'] = $name;
        if ($ipAllowlist !== null) $body['ip_allowlist'] = $ipAllowlist;

        return $this->patchRequest("api_tokens/{$tokenId}", ApiToken::class, $body);
    }

    public function delete(string $tokenId): void
    {
        $this->deleteRequest("api_tokens/{$tokenId}");
    }
}

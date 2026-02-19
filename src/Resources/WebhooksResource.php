<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\Webhook;

class WebhooksResource extends BaseResource
{
    /**
     * @return CursorIterator<Webhook>
     */
    public function list(?int $page = null, ?int $perPage = null): CursorIterator
    {
        $params = [];
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;

        return $this->listResource('webhooks', Webhook::class, $params);
    }

    public function get(string $webhookId): Webhook
    {
        return $this->getRequest("webhooks/{$webhookId}", Webhook::class);
    }

    public function create(
        string $url,
        array $events,
        ?string $description = null,
        ?bool $enabled = null,
    ): Webhook {
        $body = ['url' => $url, 'events' => $events];
        if ($description !== null) $body['description'] = $description;
        if ($enabled !== null) $body['enabled'] = $enabled;

        return $this->postRequest('webhooks', Webhook::class, $body);
    }

    public function update(
        string $webhookId,
        ?string $url = null,
        ?array $events = null,
        ?string $description = null,
        ?bool $enabled = null,
    ): Webhook {
        $body = [];
        if ($url !== null) $body['url'] = $url;
        if ($events !== null) $body['events'] = $events;
        if ($description !== null) $body['description'] = $description;
        if ($enabled !== null) $body['enabled'] = $enabled;

        return $this->patchRequest("webhooks/{$webhookId}", Webhook::class, $body);
    }

    public function delete(string $webhookId): void
    {
        $this->deleteRequest("webhooks/{$webhookId}");
    }

    public function regenerateSecret(string $webhookId): Webhook
    {
        $response = $this->transport->post("webhooks/{$webhookId}/regenerate_secret");
        $decoded = $this->decodeResponse($response);
        return new Webhook($decoded['data']);
    }
}

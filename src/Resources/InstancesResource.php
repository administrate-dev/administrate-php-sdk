<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\Instance;

class InstancesResource extends BaseResource
{
    /**
     * @return CursorIterator<Instance>
     */
    public function list(
        ?string $clientId = null,
        ?string $serviceType = null,
        ?string $syncStatus = null,
        ?int $page = null,
        ?int $perPage = null,
    ): CursorIterator {
        $params = [];
        if ($clientId !== null) $params['company_id'] = $clientId;
        if ($serviceType !== null) $params['service_type'] = $serviceType;
        if ($syncStatus !== null) $params['sync_status'] = $syncStatus;
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;

        return $this->listResource('instances', Instance::class, $params);
    }

    public function get(string $instanceId): Instance
    {
        return $this->getRequest("instances/{$instanceId}", Instance::class);
    }

    public function create(
        string $clientId,
        string $name,
        string $baseUrl,
        string $apiKey,
        ?string $serviceType = null,
    ): Instance {
        $body = [
            'company_id' => $clientId,
            'name' => $name,
            'base_url' => $baseUrl,
            'api_key' => $apiKey,
        ];
        if ($serviceType !== null) $body['service_type'] = $serviceType;

        return $this->postRequest('instances', Instance::class, $body);
    }

    public function update(
        string $instanceId,
        ?string $name = null,
        ?string $baseUrl = null,
        ?string $apiKey = null,
        ?string $serviceType = null,
    ): Instance {
        $body = [];
        if ($name !== null) $body['name'] = $name;
        if ($baseUrl !== null) $body['base_url'] = $baseUrl;
        if ($apiKey !== null) $body['api_key'] = $apiKey;
        if ($serviceType !== null) $body['service_type'] = $serviceType;

        return $this->patchRequest("instances/{$instanceId}", Instance::class, $body);
    }

    public function delete(string $instanceId): void
    {
        $this->deleteRequest("instances/{$instanceId}");
    }

    public function sync(string $instanceId, ?string $syncType = null): void
    {
        $body = [];
        if ($syncType !== null) $body['sync_type'] = $syncType;

        $this->transport->post("instances/{$instanceId}/sync", $body);
    }

    public function syncAll(?string $syncType = null, ?string $clientId = null, ?string $serviceType = null): void
    {
        $body = [];
        if ($syncType !== null) $body['sync_type'] = $syncType;
        if ($clientId !== null) $body['company_id'] = $clientId;
        if ($serviceType !== null) $body['service_type'] = $serviceType;

        $this->transport->post('instances/sync', $body);
    }
}

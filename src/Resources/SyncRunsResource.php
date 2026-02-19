<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\SyncHealthEntry;
use Administrate\Models\SyncRun;

class SyncRunsResource extends BaseResource
{
    /**
     * @return CursorIterator<SyncRun>
     */
    public function list(
        ?string $instanceId = null,
        ?string $clientId = null,
        ?string $syncType = null,
        ?string $status = null,
        ?string $startDate = null,
        ?string $endDate = null,
        ?int $page = null,
        ?int $perPage = null,
    ): CursorIterator {
        $params = [];
        if ($instanceId !== null) $params['instance_id'] = $instanceId;
        if ($clientId !== null) $params['company_id'] = $clientId;
        if ($syncType !== null) $params['sync_type'] = $syncType;
        if ($status !== null) $params['status'] = $status;
        if ($startDate !== null) $params['start_date'] = $startDate;
        if ($endDate !== null) $params['end_date'] = $endDate;
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;

        return $this->listResource('sync_runs', SyncRun::class, $params);
    }

    public function get(string $syncRunId): SyncRun
    {
        return $this->getRequest("sync_runs/{$syncRunId}", SyncRun::class);
    }

    /**
     * @return SyncHealthEntry[]
     */
    public function health(): array
    {
        $response = $this->transport->get('sync_runs/health');
        $body = $this->decodeResponse($response);
        return array_map(
            fn(array $item) => new SyncHealthEntry($item),
            $body['data'] ?? [],
        );
    }
}

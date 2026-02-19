<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\Workflow;

class WorkflowsResource extends BaseResource
{
    /**
     * @return CursorIterator<Workflow>
     */
    public function list(
        ?string $clientId = null,
        ?string $instanceId = null,
        ?bool $active = null,
        ?string $search = null,
        ?int $page = null,
        ?int $perPage = null,
    ): CursorIterator {
        $params = [];
        if ($clientId !== null) $params['company_id'] = $clientId;
        if ($instanceId !== null) $params['instance_id'] = $instanceId;
        if ($active !== null) $params['active'] = $active ? 'true' : 'false';
        if ($search !== null) $params['search'] = $search;
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;

        return $this->listResource('workflows', Workflow::class, $params);
    }

    public function get(string $workflowId): Workflow
    {
        return $this->getRequest("workflows/{$workflowId}", Workflow::class);
    }

    public function update(
        string $workflowId,
        ?int $minutesSavedPerSuccess = null,
        ?int $minutesSavedPerFailure = null,
    ): Workflow {
        $body = [];
        if ($minutesSavedPerSuccess !== null) $body['minutes_saved_per_success'] = $minutesSavedPerSuccess;
        if ($minutesSavedPerFailure !== null) $body['minutes_saved_per_failure'] = $minutesSavedPerFailure;

        return $this->patchRequest("workflows/{$workflowId}", Workflow::class, $body);
    }
}

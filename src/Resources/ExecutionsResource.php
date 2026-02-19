<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\Execution;

class ExecutionsResource extends BaseResource
{
    /**
     * @return CursorIterator<Execution>
     */
    public function list(
        ?string $clientId = null,
        ?string $instanceId = null,
        ?string $workflowId = null,
        ?string $status = null,
        ?string $errorCategory = null,
        ?string $startDate = null,
        ?string $endDate = null,
        ?bool $errorsOnly = null,
        ?int $page = null,
        ?int $perPage = null,
    ): CursorIterator {
        $params = [];
        if ($clientId !== null) $params['company_id'] = $clientId;
        if ($instanceId !== null) $params['instance_id'] = $instanceId;
        if ($workflowId !== null) $params['workflow_id'] = $workflowId;
        if ($status !== null) $params['status'] = $status;
        if ($errorCategory !== null) $params['error_category'] = $errorCategory;
        if ($startDate !== null) $params['start_date'] = $startDate;
        if ($endDate !== null) $params['end_date'] = $endDate;
        if ($errorsOnly !== null) $params['errors_only'] = $errorsOnly ? 'true' : 'false';
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;

        return $this->listResource('executions', Execution::class, $params);
    }

    public function get(string $executionId): Execution
    {
        return $this->getRequest("executions/{$executionId}", Execution::class);
    }
}

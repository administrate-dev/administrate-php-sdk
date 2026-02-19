<?php

declare(strict_types=1);

namespace Administrate;

use Administrate\Exceptions\AdministrateException;
use Administrate\Resources\AccountResource;
use Administrate\Resources\ApiTokensResource;
use Administrate\Resources\ClientsResource;
use Administrate\Resources\ExecutionsResource;
use Administrate\Resources\InstancesResource;
use Administrate\Resources\LlmCostsResource;
use Administrate\Resources\LlmProjectsResource;
use Administrate\Resources\LlmProvidersResource;
use Administrate\Resources\SyncRunsResource;
use Administrate\Resources\UsersResource;
use Administrate\Resources\WebhooksResource;
use Administrate\Resources\WorkflowsResource;
use Psr\Http\Client\ClientInterface;

class Administrate
{
    public readonly AccountResource $account;
    public readonly ClientsResource $clients;
    public readonly InstancesResource $instances;
    public readonly WorkflowsResource $workflows;
    public readonly ExecutionsResource $executions;
    public readonly SyncRunsResource $syncRuns;
    public readonly UsersResource $users;
    public readonly WebhooksResource $webhooks;
    public readonly ApiTokensResource $apiTokens;
    public readonly LlmProvidersResource $llmProviders;
    public readonly LlmProjectsResource $llmProjects;
    public readonly LlmCostsResource $llmCosts;

    public function __construct(
        string $apiKey,
        string $baseUrl = Constants::DEFAULT_BASE_URL,
        int $timeout = Constants::DEFAULT_TIMEOUT,
        int $maxRetries = Constants::DEFAULT_MAX_RETRIES,
        ?ClientInterface $client = null,
    ) {
        if (empty($apiKey)) {
            throw new AdministrateException('api_key is required');
        }

        if (!str_starts_with($apiKey, 'sk_live_')) {
            throw new AdministrateException("api_key must start with 'sk_live_'");
        }

        $transport = new Transport($apiKey, $baseUrl, $timeout, $maxRetries, $client);

        $this->account = new AccountResource($transport);
        $this->clients = new ClientsResource($transport);
        $this->instances = new InstancesResource($transport);
        $this->workflows = new WorkflowsResource($transport);
        $this->executions = new ExecutionsResource($transport);
        $this->syncRuns = new SyncRunsResource($transport);
        $this->users = new UsersResource($transport);
        $this->webhooks = new WebhooksResource($transport);
        $this->apiTokens = new ApiTokensResource($transport);
        $this->llmProviders = new LlmProvidersResource($transport);
        $this->llmProjects = new LlmProjectsResource($transport);
        $this->llmCosts = new LlmCostsResource($transport);
    }
}

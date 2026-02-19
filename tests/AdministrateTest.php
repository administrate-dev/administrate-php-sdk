<?php

declare(strict_types=1);

namespace Administrate\Tests;

use Administrate\Administrate;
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

class AdministrateTest extends TestCase
{
    public function testRequiresApiKey(): void
    {
        $this->expectException(AdministrateException::class);
        $this->expectExceptionMessage('api_key is required');
        new Administrate(apiKey: '');
    }

    public function testRequiresSkLivePrefix(): void
    {
        $this->expectException(AdministrateException::class);
        $this->expectExceptionMessage("api_key must start with 'sk_live_'");
        new Administrate(apiKey: 'invalid_key');
    }

    public function testCreatesAllResources(): void
    {
        $admin = $this->createAdministrate([]);

        $this->assertInstanceOf(AccountResource::class, $admin->account);
        $this->assertInstanceOf(ClientsResource::class, $admin->clients);
        $this->assertInstanceOf(InstancesResource::class, $admin->instances);
        $this->assertInstanceOf(WorkflowsResource::class, $admin->workflows);
        $this->assertInstanceOf(ExecutionsResource::class, $admin->executions);
        $this->assertInstanceOf(SyncRunsResource::class, $admin->syncRuns);
        $this->assertInstanceOf(UsersResource::class, $admin->users);
        $this->assertInstanceOf(WebhooksResource::class, $admin->webhooks);
        $this->assertInstanceOf(ApiTokensResource::class, $admin->apiTokens);
        $this->assertInstanceOf(LlmProvidersResource::class, $admin->llmProviders);
        $this->assertInstanceOf(LlmProjectsResource::class, $admin->llmProjects);
        $this->assertInstanceOf(LlmCostsResource::class, $admin->llmCosts);
    }

    public function testAcceptsValidApiKey(): void
    {
        $admin = $this->createAdministrate([]);
        $this->assertNotNull($admin);
    }
}

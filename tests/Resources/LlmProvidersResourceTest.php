<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\LlmProvider;
use Administrate\Tests\TestCase;

class LlmProvidersResourceTest extends TestCase
{
    public function testList(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'llm_1', 'name' => 'OpenAI', 'provider_type' => 'openai', 'sync_status' => 'synced'],
            ]),
        ]);

        $providers = [];
        foreach ($admin->llmProviders->list() as $provider) {
            $providers[] = $provider;
        }

        $this->assertCount(1, $providers);
        $this->assertInstanceOf(LlmProvider::class, $providers[0]);
        $this->assertEquals('llm_1', $providers[0]->id);
    }

    public function testGet(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'llm_123',
                'name' => 'OpenAI Production',
                'provider_type' => 'openai',
                'metrics' => [
                    'total_cost_cents' => 5000,
                    'total_tokens' => 1000000,
                    'total_requests' => 500,
                ],
            ]]),
        ]);

        $provider = $admin->llmProviders->get('llm_123');
        $this->assertEquals('llm_123', $provider->id);
        $this->assertEquals(5000, $provider->metrics->total_cost_cents);
    }

    public function testCreate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'llm_new',
                'name' => 'OpenAI',
                'provider_type' => 'openai',
            ]], 201),
        ]);

        $provider = $admin->llmProviders->create(
            name: 'OpenAI',
            providerType: 'openai',
            apiKey: 'sk-openai-key',
            organizationId: 'org-123',
        );
        $this->assertEquals('llm_new', $provider->id);
    }

    public function testUpdate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'llm_123',
                'name' => 'Updated Name',
            ]]),
        ]);

        $provider = $admin->llmProviders->update('llm_123', name: 'Updated Name');
        $this->assertEquals('Updated Name', $provider->name);
    }

    public function testDelete(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([], 204),
        ]);

        $admin->llmProviders->delete('llm_123');
        $this->assertTrue(true);
    }

    public function testSync(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([], 202),
        ]);

        $admin->llmProviders->sync('llm_123');
        $this->assertTrue(true);
    }
}

<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\Instance;
use Administrate\Tests\TestCase;

class InstancesResourceTest extends TestCase
{
    public function testList(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'n8n_1', 'name' => 'Prod n8n', 'sync_status' => 'synced'],
            ]),
        ]);

        $instances = [];
        foreach ($admin->instances->list() as $instance) {
            $instances[] = $instance;
        }

        $this->assertCount(1, $instances);
        $this->assertInstanceOf(Instance::class, $instances[0]);
        $this->assertEquals('n8n_1', $instances[0]->id);
    }

    public function testListWithFilters(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'n8n_1', 'name' => 'Prod n8n', 'company_id' => 'com_123'],
            ]),
        ]);

        $instances = [];
        foreach ($admin->instances->list(clientId: 'com_123', syncStatus: 'error') as $instance) {
            $instances[] = $instance;
        }
        $this->assertCount(1, $instances);
    }

    public function testGet(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'n8n_123',
                'name' => 'Prod n8n',
                'base_url' => 'https://n8n.example.com',
                'metrics' => ['executions_count' => 500, 'success_rate' => 98.5],
            ]]),
        ]);

        $instance = $admin->instances->get('n8n_123');
        $this->assertEquals('n8n_123', $instance->id);
        $this->assertEquals(500, $instance->metrics->executions_count);
    }

    public function testCreate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'n8n_new',
                'name' => 'New Instance',
                'base_url' => 'https://n8n.example.com',
            ]], 201),
        ]);

        $instance = $admin->instances->create(
            clientId: 'com_123',
            name: 'New Instance',
            baseUrl: 'https://n8n.example.com',
            apiKey: 'n8n_key',
        );
        $this->assertEquals('n8n_new', $instance->id);
    }

    public function testUpdate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'n8n_123',
                'name' => 'Updated Name',
            ]]),
        ]);

        $instance = $admin->instances->update('n8n_123', name: 'Updated Name');
        $this->assertEquals('Updated Name', $instance->name);
    }

    public function testDelete(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([], 204),
        ]);

        $admin->instances->delete('n8n_123');
        $this->assertTrue(true);
    }

    public function testSync(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([], 202),
        ]);

        $admin->instances->sync('n8n_123', syncType: 'all');
        $this->assertTrue(true);
    }

    public function testSyncAll(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([], 202),
        ]);

        $admin->instances->syncAll(syncType: 'workflows');
        $this->assertTrue(true);
    }
}

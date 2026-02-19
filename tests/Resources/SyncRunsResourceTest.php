<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\SyncHealthEntry;
use Administrate\Models\SyncRun;
use Administrate\Tests\TestCase;

class SyncRunsResourceTest extends TestCase
{
    public function testList(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'syn_1', 'sync_type' => 'workflows', 'status' => 'completed'],
            ]),
        ]);

        $runs = [];
        foreach ($admin->syncRuns->list() as $run) {
            $runs[] = $run;
        }

        $this->assertCount(1, $runs);
        $this->assertInstanceOf(SyncRun::class, $runs[0]);
        $this->assertEquals('syn_1', $runs[0]->id);
    }

    public function testGet(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'syn_123',
                'sync_type' => 'all',
                'status' => 'completed',
                'duration_seconds' => 12.5,
                'records_created' => 10,
                'records_updated' => 5,
            ]]),
        ]);

        $run = $admin->syncRuns->get('syn_123');
        $this->assertEquals('syn_123', $run->id);
        $this->assertEquals(12.5, $run->duration_seconds);
        $this->assertEquals(10, $run->records_created);
    }

    public function testHealth(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                [
                    'instance_id' => 'n8n_1',
                    'instance_name' => 'Prod',
                    'sync_status' => 'synced',
                    'workflows' => [
                        'last_synced_at' => '2025-01-01T00:00:00Z',
                        'last_run' => ['id' => 'syn_1', 'status' => 'completed'],
                    ],
                    'executions' => [
                        'last_synced_at' => '2025-01-01T00:00:00Z',
                        'last_run' => ['id' => 'syn_2', 'status' => 'completed'],
                    ],
                ],
            ]]),
        ]);

        $health = $admin->syncRuns->health();
        $this->assertCount(1, $health);
        $this->assertInstanceOf(SyncHealthEntry::class, $health[0]);
        $this->assertEquals('n8n_1', $health[0]->instance_id);
        $this->assertEquals('synced', $health[0]->sync_status);
        $this->assertNotNull($health[0]->workflows);
        $this->assertEquals('syn_1', $health[0]->workflows->last_run->id);
    }
}

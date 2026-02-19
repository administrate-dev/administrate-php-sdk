<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\Execution;
use Administrate\Tests\TestCase;

class ExecutionsResourceTest extends TestCase
{
    public function testList(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'exe_1', 'workflow_name' => 'Onboarding', 'status' => 'success'],
                ['id' => 'exe_2', 'workflow_name' => 'Sync', 'status' => 'failed'],
            ]),
        ]);

        $executions = [];
        foreach ($admin->executions->list() as $ex) {
            $executions[] = $ex;
        }

        $this->assertCount(2, $executions);
        $this->assertInstanceOf(Execution::class, $executions[0]);
        $this->assertEquals('success', $executions[0]->status);
    }

    public function testListWithFilters(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'exe_2', 'status' => 'failed', 'error_category' => 'timeout'],
            ]),
        ]);

        $executions = [];
        foreach ($admin->executions->list(errorsOnly: true, clientId: 'com_123') as $ex) {
            $executions[] = $ex;
        }
        $this->assertCount(1, $executions);
    }

    public function testGet(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'exe_123',
                'workflow_name' => 'Onboarding',
                'status' => 'failed',
                'error_category' => 'timeout',
                'error_message' => 'Connection timed out',
                'duration_ms' => 30000,
            ]]),
        ]);

        $ex = $admin->executions->get('exe_123');
        $this->assertEquals('exe_123', $ex->id);
        $this->assertEquals('failed', $ex->status);
        $this->assertEquals('timeout', $ex->error_category);
        $this->assertEquals(30000, $ex->duration_ms);
    }
}

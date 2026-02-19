<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\Workflow;
use Administrate\Tests\TestCase;

class WorkflowsResourceTest extends TestCase
{
    public function testList(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'wfl_1', 'name' => 'Onboarding', 'is_active' => true],
            ]),
        ]);

        $workflows = [];
        foreach ($admin->workflows->list() as $wf) {
            $workflows[] = $wf;
        }

        $this->assertCount(1, $workflows);
        $this->assertInstanceOf(Workflow::class, $workflows[0]);
        $this->assertEquals('wfl_1', $workflows[0]->id);
        $this->assertTrue($workflows[0]->is_active);
    }

    public function testListWithFilters(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'wfl_1', 'name' => 'Onboarding', 'is_active' => true],
            ]),
        ]);

        $workflows = [];
        foreach ($admin->workflows->list(clientId: 'com_123', active: true, search: 'onboarding') as $wf) {
            $workflows[] = $wf;
        }
        $this->assertCount(1, $workflows);
    }

    public function testGet(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'wfl_123',
                'name' => 'Test Workflow',
                'metrics' => [
                    'executions_count' => 50,
                    'success_count' => 48,
                    'failure_count' => 2,
                    'success_rate' => 96.0,
                    'time_saved_minutes' => 75.0,
                ],
            ]]),
        ]);

        $wf = $admin->workflows->get('wfl_123');
        $this->assertEquals('wfl_123', $wf->id);
        $this->assertEquals(50, $wf->metrics->executions_count);
        $this->assertEquals(96.0, $wf->metrics->success_rate);
    }

    public function testUpdate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'wfl_123',
                'minutes_saved_per_success' => 15,
                'minutes_saved_per_failure' => 5,
            ]]),
        ]);

        $wf = $admin->workflows->update('wfl_123', minutesSavedPerSuccess: 15, minutesSavedPerFailure: 5);
        $this->assertEquals(15, $wf->minutes_saved_per_success);
    }
}

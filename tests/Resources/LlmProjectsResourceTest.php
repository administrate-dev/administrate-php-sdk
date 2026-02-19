<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\LlmProject;
use Administrate\Tests\TestCase;

class LlmProjectsResourceTest extends TestCase
{
    public function testList(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'proj_1', 'name' => 'Default Project', 'total_cost_cents' => 1500],
            ]),
        ]);

        $projects = [];
        foreach ($admin->llmProjects->list('llm_123') as $project) {
            $projects[] = $project;
        }

        $this->assertCount(1, $projects);
        $this->assertInstanceOf(LlmProject::class, $projects[0]);
        $this->assertEquals('proj_1', $projects[0]->id);
    }

    public function testUpdate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'proj_1',
                'name' => 'Default Project',
                'client_id' => 'com_123',
                'client_name' => 'Acme Corp',
            ]]),
        ]);

        $project = $admin->llmProjects->update('llm_123', 'proj_1', clientId: 'com_123');
        $this->assertEquals('com_123', $project->client_id);
        $this->assertEquals('Acme Corp', $project->client_name);
    }
}

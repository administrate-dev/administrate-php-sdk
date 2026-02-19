<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\LlmCostByClientResponse;
use Administrate\Models\LlmCostByProviderResponse;
use Administrate\Models\LlmCostSummaryResponse;
use Administrate\Tests\TestCase;

class LlmCostsResourceTest extends TestCase
{
    public function testSummary(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([
                'data' => [
                    'summary' => [
                        'total_cost_cents' => 5000,
                        'total_tokens' => 1000000,
                        'total_input_tokens' => 800000,
                        'total_output_tokens' => 200000,
                        'total_requests' => 500,
                        'providers_count' => 2,
                    ],
                    'providers' => [
                        ['id' => 'llm_1', 'name' => 'OpenAI', 'provider_type' => 'openai', 'cost_cents' => 3000, 'tokens' => 600000, 'requests' => 300],
                    ],
                    'models' => [
                        ['model' => 'gpt-4', 'cost_cents' => 2000, 'tokens' => 200000, 'requests' => 100],
                    ],
                    'daily' => [
                        ['date' => '2025-01-01', 'cost_cents' => 500, 'tokens' => 100000],
                    ],
                ],
                'meta' => ['start_date' => '2025-01-01', 'end_date' => '2025-01-07'],
            ]),
        ]);

        $result = $admin->llmCosts->summary();
        $this->assertInstanceOf(LlmCostSummaryResponse::class, $result);
        $this->assertEquals(5000, $result->data->summary->total_cost_cents);
        $this->assertEquals(1000000, $result->data->summary->total_tokens);
        $this->assertCount(1, $result->data->providers);
        $this->assertEquals('OpenAI', $result->data->providers[0]->name);
        $this->assertCount(1, $result->data->models);
        $this->assertEquals('gpt-4', $result->data->models[0]->model);
        $this->assertCount(1, $result->data->daily);
        $this->assertEquals('2025-01-01', $result->meta->start_date);
    }

    public function testSummaryWithDateRange(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([
                'data' => [
                    'summary' => ['total_cost_cents' => 1000, 'total_tokens' => 50000],
                    'providers' => [],
                    'models' => [],
                    'daily' => [],
                ],
                'meta' => ['start_date' => '2025-01-01', 'end_date' => '2025-01-31'],
            ]),
        ]);

        $result = $admin->llmCosts->summary(startDate: '2025-01-01', endDate: '2025-01-31');
        $this->assertEquals(1000, $result->data->summary->total_cost_cents);
    }

    public function testByClient(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([
                'data' => [
                    ['id' => 'com_1', 'name' => 'Acme', 'cost_cents' => 2500, 'tokens' => 500000],
                    ['id' => 'com_2', 'name' => 'Globex', 'cost_cents' => 1500, 'tokens' => 300000],
                ],
                'meta' => ['start_date' => '2025-01-01', 'end_date' => '2025-01-07'],
            ]),
        ]);

        $result = $admin->llmCosts->byClient();
        $this->assertInstanceOf(LlmCostByClientResponse::class, $result);
        $this->assertCount(2, $result->data);
        $this->assertEquals('Acme', $result->data[0]->name);
        $this->assertEquals(2500, $result->data[0]->cost_cents);
    }

    public function testByProvider(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([
                'data' => [
                    ['id' => 'llm_1', 'name' => 'OpenAI', 'provider_type' => 'openai', 'cost_cents' => 3000, 'tokens' => 600000, 'requests' => 300],
                ],
                'meta' => ['start_date' => '2025-01-01', 'end_date' => '2025-01-07'],
            ]),
        ]);

        $result = $admin->llmCosts->byProvider();
        $this->assertInstanceOf(LlmCostByProviderResponse::class, $result);
        $this->assertCount(1, $result->data);
        $this->assertEquals('OpenAI', $result->data[0]->name);
    }
}

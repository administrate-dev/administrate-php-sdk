<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\Webhook;
use Administrate\Tests\TestCase;

class WebhooksResourceTest extends TestCase
{
    public function testList(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'whk_1', 'url' => 'https://example.com/hook', 'events' => ['execution.failed'], 'enabled' => true],
            ]),
        ]);

        $webhooks = [];
        foreach ($admin->webhooks->list() as $wh) {
            $webhooks[] = $wh;
        }

        $this->assertCount(1, $webhooks);
        $this->assertInstanceOf(Webhook::class, $webhooks[0]);
        $this->assertEquals('whk_1', $webhooks[0]->id);
        $this->assertTrue($webhooks[0]->enabled);
    }

    public function testGet(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'whk_123',
                'url' => 'https://example.com/hook',
                'events' => ['execution.failed', 'sync.failed'],
                'enabled' => true,
            ]]),
        ]);

        $wh = $admin->webhooks->get('whk_123');
        $this->assertEquals('whk_123', $wh->id);
        $this->assertCount(2, $wh->events);
    }

    public function testCreate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'whk_new',
                'url' => 'https://example.com/hook',
                'events' => ['execution.failed'],
                'secret' => 'whsec_abc123',
            ]], 201),
        ]);

        $wh = $admin->webhooks->create(
            url: 'https://example.com/hook',
            events: ['execution.failed'],
            description: 'Slack alerts',
        );
        $this->assertEquals('whk_new', $wh->id);
        $this->assertEquals('whsec_abc123', $wh->secret);
    }

    public function testUpdate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'whk_123',
                'enabled' => false,
            ]]),
        ]);

        $wh = $admin->webhooks->update('whk_123', enabled: false);
        $this->assertFalse($wh->enabled);
    }

    public function testDelete(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([], 204),
        ]);

        $admin->webhooks->delete('whk_123');
        $this->assertTrue(true);
    }

    public function testRegenerateSecret(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'whk_123',
                'secret' => 'whsec_new456',
            ]]),
        ]);

        $wh = $admin->webhooks->regenerateSecret('whk_123');
        $this->assertEquals('whsec_new456', $wh->secret);
    }
}

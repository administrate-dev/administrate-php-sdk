<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\Client;
use Administrate\Tests\TestCase;

class ClientsResourceTest extends TestCase
{
    public function testList(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'com_1', 'name' => 'Client 1', 'code' => 'c1'],
                ['id' => 'com_2', 'name' => 'Client 2', 'code' => 'c2'],
            ]),
        ]);

        $clients = [];
        foreach ($admin->clients->list() as $client) {
            $clients[] = $client;
        }

        $this->assertCount(2, $clients);
        $this->assertInstanceOf(Client::class, $clients[0]);
        $this->assertEquals('com_1', $clients[0]->id);
        $this->assertEquals('Client 1', $clients[0]->name);
    }

    public function testGet(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'com_123',
                'name' => 'Acme Corp',
                'code' => 'acme',
                'metrics' => [
                    'executions_count' => 100,
                    'success_rate' => 95.5,
                    'failure_count' => 5,
                    'time_saved_minutes' => 150.0,
                ],
            ]]),
        ]);

        $client = $admin->clients->get('com_123');
        $this->assertInstanceOf(Client::class, $client);
        $this->assertEquals('com_123', $client->id);
        $this->assertEquals('Acme Corp', $client->name);
        $this->assertEquals(100, $client->metrics->executions_count);
        $this->assertEquals(95.5, $client->metrics->success_rate);
    }

    public function testCreate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'com_new',
                'name' => 'New Client',
                'code' => 'new',
                'contact_email' => 'contact@example.com',
            ]], 201),
        ]);

        $client = $admin->clients->create(
            name: 'New Client',
            code: 'new',
            contactEmail: 'contact@example.com',
        );
        $this->assertEquals('com_new', $client->id);
        $this->assertEquals('New Client', $client->name);
    }

    public function testUpdate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'com_123',
                'name' => 'Updated Name',
                'notes' => 'Enterprise tier',
            ]]),
        ]);

        $client = $admin->clients->update('com_123', notes: 'Enterprise tier');
        $this->assertEquals('Enterprise tier', $client->notes);
    }

    public function testDelete(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([], 204),
        ]);

        $admin->clients->delete('com_123');
        $this->assertTrue(true); // No exception thrown
    }
}

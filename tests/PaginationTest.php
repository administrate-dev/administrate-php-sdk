<?php

declare(strict_types=1);

namespace Administrate\Tests;

use Administrate\CursorIterator;
use Administrate\Models\Client;
use Administrate\Page;
use Administrate\Transport;

class PaginationTest extends TestCase
{
    public function testFirstPage(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'com_1', 'name' => 'Client 1'],
                ['id' => 'com_2', 'name' => 'Client 2'],
            ]),
        ]);

        $page = $admin->clients->list()->firstPage();

        $this->assertInstanceOf(Page::class, $page);
        $this->assertCount(2, $page);
        $this->assertEquals('com_1', $page->data[0]->id);
        $this->assertEquals('Client 1', $page->data[0]->name);
    }

    public function testAutoPageIteration(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse(
                [['id' => 'com_1', 'name' => 'Client 1']],
                page: 1,
                totalPages: 2,
                hasMore: true,
            ),
            self::paginatedResponse(
                [['id' => 'com_2', 'name' => 'Client 2']],
                page: 2,
                totalPages: 2,
                hasMore: false,
            ),
        ]);

        $clients = [];
        foreach ($admin->clients->list() as $client) {
            $clients[] = $client;
        }

        $this->assertCount(2, $clients);
        $this->assertEquals('com_1', $clients[0]->id);
        $this->assertEquals('com_2', $clients[1]->id);
    }

    public function testEmptyPage(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([]),
        ]);

        $page = $admin->clients->list()->firstPage();
        $this->assertCount(0, $page);
        $this->assertFalse($page->hasMore());
    }

    public function testPageIsIterable(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'com_1', 'name' => 'Client 1'],
            ]),
        ]);

        $page = $admin->clients->list()->firstPage();
        $items = [];
        foreach ($page as $item) {
            $items[] = $item;
        }

        $this->assertCount(1, $items);
        $this->assertInstanceOf(Client::class, $items[0]);
    }

    public function testIteratorYieldsCorrectModelType(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'com_1', 'name' => 'Client 1'],
            ]),
        ]);

        foreach ($admin->clients->list() as $client) {
            $this->assertInstanceOf(Client::class, $client);
        }
    }
}

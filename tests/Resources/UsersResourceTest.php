<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\Invitation;
use Administrate\Models\User;
use Administrate\Tests\TestCase;

class UsersResourceTest extends TestCase
{
    public function testList(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'usr_1', 'email' => 'user@example.com', 'name' => 'Test User', 'role' => 'admin'],
            ]),
        ]);

        $users = [];
        foreach ($admin->users->list() as $user) {
            $users[] = $user;
        }

        $this->assertCount(1, $users);
        $this->assertInstanceOf(User::class, $users[0]);
        $this->assertEquals('usr_1', $users[0]->id);
        $this->assertEquals('admin', $users[0]->role);
    }

    public function testGet(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'usr_123',
                'email' => 'user@example.com',
                'name' => 'Test User',
                'role' => 'admin',
            ]]),
        ]);

        $user = $admin->users->get('usr_123');
        $this->assertEquals('usr_123', $user->id);
        $this->assertEquals('user@example.com', $user->email);
    }

    public function testInvite(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'inv_123',
                'email' => 'new@example.com',
                'role' => 'member',
                'expires_at' => '2025-02-01T00:00:00Z',
            ]], 201),
        ]);

        $invitation = $admin->users->invite(email: 'new@example.com', role: 'member');
        $this->assertInstanceOf(Invitation::class, $invitation);
        $this->assertEquals('new@example.com', $invitation->email);
        $this->assertEquals('member', $invitation->role);
    }

    public function testUpdate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'usr_123',
                'role' => 'admin',
            ]]),
        ]);

        $user = $admin->users->update('usr_123', role: 'admin');
        $this->assertEquals('admin', $user->role);
    }

    public function testDelete(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([], 204),
        ]);

        $admin->users->delete('usr_123');
        $this->assertTrue(true);
    }
}

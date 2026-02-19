<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\Account;
use Administrate\Models\MeResponse;
use Administrate\Tests\TestCase;

class AccountResourceTest extends TestCase
{
    public function testMe(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'token' => ['name' => 'Test Token', 'permission' => 'full', 'expires_at' => null],
                'account' => ['id' => 'acc_123', 'name' => 'My Agency', 'plan' => 'pro'],
            ]]),
        ]);

        $me = $admin->account->me();
        $this->assertInstanceOf(MeResponse::class, $me);
        $this->assertEquals('Test Token', $me->token->name);
        $this->assertEquals('full', $me->token->permission);
        $this->assertEquals('acc_123', $me->account->id);
        $this->assertEquals('My Agency', $me->account->name);
    }

    public function testGet(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'acc_123',
                'name' => 'My Agency',
                'plan' => 'pro',
                'billing_email' => 'billing@example.com',
            ]]),
        ]);

        $account = $admin->account->get();
        $this->assertInstanceOf(Account::class, $account);
        $this->assertEquals('acc_123', $account->id);
        $this->assertEquals('My Agency', $account->name);
        $this->assertEquals('pro', $account->plan);
    }

    public function testUpdate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'acc_123',
                'name' => 'Updated Agency',
                'billing_email' => 'new@example.com',
            ]]),
        ]);

        $account = $admin->account->update(name: 'Updated Agency', billingEmail: 'new@example.com');
        $this->assertEquals('Updated Agency', $account->name);
        $this->assertEquals('new@example.com', $account->billing_email);
    }
}

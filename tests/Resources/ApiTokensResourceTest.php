<?php

declare(strict_types=1);

namespace Administrate\Tests\Resources;

use Administrate\Models\ApiToken;
use Administrate\Tests\TestCase;

class ApiTokensResourceTest extends TestCase
{
    public function testList(): void
    {
        $admin = $this->createAdministrate([
            self::paginatedResponse([
                ['id' => 'tok_1', 'name' => 'CI Token', 'permission' => 'read', 'token_hint' => 'sk_live_...abc'],
            ]),
        ]);

        $tokens = [];
        foreach ($admin->apiTokens->list() as $token) {
            $tokens[] = $token;
        }

        $this->assertCount(1, $tokens);
        $this->assertInstanceOf(ApiToken::class, $tokens[0]);
        $this->assertEquals('tok_1', $tokens[0]->id);
    }

    public function testGet(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'tok_123',
                'name' => 'CI Token',
                'permission' => 'read',
                'active' => true,
                'created_by' => ['id' => 'usr_1', 'name' => 'Admin'],
            ]]),
        ]);

        $token = $admin->apiTokens->get('tok_123');
        $this->assertEquals('tok_123', $token->id);
        $this->assertTrue($token->active);
        $this->assertEquals('Admin', $token->created_by->name);
    }

    public function testCreate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'tok_new',
                'name' => 'New Token',
                'permission' => 'read',
                'token' => 'sk_live_new_token_value',
            ]], 201),
        ]);

        $token = $admin->apiTokens->create(
            name: 'New Token',
            permission: 'read',
            ipAllowlist: ['10.0.0.0/8'],
            expiresIn: '90_days',
        );
        $this->assertEquals('tok_new', $token->id);
        $this->assertEquals('sk_live_new_token_value', $token->token);
    }

    public function testUpdate(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse(['data' => [
                'id' => 'tok_123',
                'name' => 'Updated Name',
            ]]),
        ]);

        $token = $admin->apiTokens->update('tok_123', name: 'Updated Name');
        $this->assertEquals('Updated Name', $token->name);
    }

    public function testDelete(): void
    {
        $admin = $this->createAdministrate([
            self::jsonResponse([], 204),
        ]);

        $admin->apiTokens->delete('tok_123');
        $this->assertTrue(true);
    }
}

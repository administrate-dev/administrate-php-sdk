<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\Invitation;
use Administrate\Models\User;

class UsersResource extends BaseResource
{
    /**
     * @return CursorIterator<User>
     */
    public function list(?int $page = null, ?int $perPage = null): CursorIterator
    {
        $params = [];
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;

        return $this->listResource('users', User::class, $params);
    }

    public function get(string $userId): User
    {
        return $this->getRequest("users/{$userId}", User::class);
    }

    public function invite(string $email, ?string $role = null): Invitation
    {
        $body = ['email' => $email];
        if ($role !== null) $body['role'] = $role;

        return $this->postRequest('users/invite', Invitation::class, $body);
    }

    public function update(string $userId, string $role): User
    {
        return $this->patchRequest("users/{$userId}", User::class, ['role' => $role]);
    }

    public function delete(string $userId): void
    {
        $this->deleteRequest("users/{$userId}");
    }
}

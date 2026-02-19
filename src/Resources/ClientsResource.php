<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\CursorIterator;
use Administrate\Models\Client;

class ClientsResource extends BaseResource
{
    /**
     * @return CursorIterator<Client>
     */
    public function list(?int $page = null, ?int $perPage = null): CursorIterator
    {
        $params = [];
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;

        return $this->listResource('clients', Client::class, $params);
    }

    public function get(string $clientId): Client
    {
        return $this->getRequest("clients/{$clientId}", Client::class);
    }

    public function create(
        string $name,
        ?string $code = null,
        ?string $notes = null,
        ?string $timezone = null,
        ?string $contactFirstName = null,
        ?string $contactLastName = null,
        ?string $contactEmail = null,
        ?string $contactPhone = null,
    ): Client {
        $body = ['name' => $name];
        if ($code !== null) $body['code'] = $code;
        if ($notes !== null) $body['notes'] = $notes;
        if ($timezone !== null) $body['timezone'] = $timezone;
        if ($contactFirstName !== null) $body['contact_first_name'] = $contactFirstName;
        if ($contactLastName !== null) $body['contact_last_name'] = $contactLastName;
        if ($contactEmail !== null) $body['contact_email'] = $contactEmail;
        if ($contactPhone !== null) $body['contact_phone'] = $contactPhone;

        return $this->postRequest('clients', Client::class, $body);
    }

    public function update(
        string $clientId,
        ?string $name = null,
        ?string $code = null,
        ?string $notes = null,
        ?string $timezone = null,
        ?string $contactFirstName = null,
        ?string $contactLastName = null,
        ?string $contactEmail = null,
        ?string $contactPhone = null,
    ): Client {
        $body = [];
        if ($name !== null) $body['name'] = $name;
        if ($code !== null) $body['code'] = $code;
        if ($notes !== null) $body['notes'] = $notes;
        if ($timezone !== null) $body['timezone'] = $timezone;
        if ($contactFirstName !== null) $body['contact_first_name'] = $contactFirstName;
        if ($contactLastName !== null) $body['contact_last_name'] = $contactLastName;
        if ($contactEmail !== null) $body['contact_email'] = $contactEmail;
        if ($contactPhone !== null) $body['contact_phone'] = $contactPhone;

        return $this->patchRequest("clients/{$clientId}", Client::class, $body);
    }

    public function delete(string $clientId): void
    {
        $this->deleteRequest("clients/{$clientId}");
    }
}

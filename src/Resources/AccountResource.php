<?php

declare(strict_types=1);

namespace Administrate\Resources;

use Administrate\Models\Account;
use Administrate\Models\MeResponse;

class AccountResource extends BaseResource
{
    public function me(): MeResponse
    {
        $response = $this->transport->get('me');
        $body = $this->decodeResponse($response);
        return new MeResponse($body['data'] ?? $body);
    }

    public function get(): Account
    {
        return $this->getRequest('account', Account::class);
    }

    public function update(
        ?string $name = null,
        ?string $billingEmail = null,
        ?string $timezone = null,
    ): Account {
        $body = [];
        if ($name !== null) $body['name'] = $name;
        if ($billingEmail !== null) $body['billing_email'] = $billingEmail;
        if ($timezone !== null) $body['timezone'] = $timezone;

        return $this->patchRequest('account', Account::class, $body);
    }
}

<?php

declare(strict_types=1);

namespace Administrate\Models;

class Account extends BaseModel
{
    public readonly ?string $id;
    public readonly ?string $name;
    public readonly ?string $slug;
    public readonly ?string $billing_email;
    public readonly ?string $phone;
    public readonly ?string $timezone;
    public readonly ?string $logo_url;
    public readonly ?string $plan;
    public readonly ?string $plan_name;
    public readonly ?bool $on_trial;
    public readonly ?string $trial_ends_at;
    public readonly mixed $usage;
    public readonly ?string $created_at;
    public readonly ?string $updated_at;
}

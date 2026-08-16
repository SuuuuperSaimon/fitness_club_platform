<?php

namespace App\OrganizationOnboarding\Company\Domain;

final readonly class OwnerId
{
    public function __construct(
        private string $ownerId
    )
    {
    }

    public function value(): string
    {
        return $this->ownerId;
    }
}

<?php

namespace App\OrganizationOnboarding\Company\Application\Create;

final readonly class CreateCompanyCommand
{
    public function __construct(
        private string $name,
        private string $ownerId,
        private string $email,
        private string $phoneNumber,
    ) {
    }

    public function name(): string
    {
        return $this->name;
    }

    public function ownerId(): string
    {
        return $this->ownerId;
    }

    public function email(): string
    {
        return $this->email;
    }

    public function phoneNumber(): string
    {
        return $this->phoneNumber;
    }
}

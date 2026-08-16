<?php

namespace App\OrganizationOnboarding\Company\Domain;

final readonly class PhoneNumber
{
    public function __construct(
        private string $phoneNumber,
    ) {
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->phoneNumber;
    }
}

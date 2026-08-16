<?php

namespace App\OrganizationOnboarding\Company\Domain;

final readonly class Email
{
    public function __construct(
        private string $email,
    ) {
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->email;
    }
}

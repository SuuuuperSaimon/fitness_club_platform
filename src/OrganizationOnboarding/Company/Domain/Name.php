<?php

namespace App\OrganizationOnboarding\Company\Domain;

final readonly class Name
{
    public function __construct(
        private string $name,
    ) {
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->name;
    }
}

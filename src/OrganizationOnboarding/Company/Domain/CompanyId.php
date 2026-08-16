<?php

namespace App\OrganizationOnboarding\Company\Domain;

use Ramsey\Uuid\Uuid;

final readonly class CompanyId
{
    private function __construct(
        private string $companyId
    ) {
    }

    /**
     * @return string
     */
    public function value(): string
    {
        return $this->companyId;
    }

    public static function generate(): self
    {
        return new self(Uuid::uuid7()->toString());
    }
}

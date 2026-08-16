<?php

namespace App\OrganizationOnboarding\Company\Application\Create;

use App\OrganizationOnboarding\Company\Domain\CompanyId;

final readonly class CreateCompanyResult
{
    public function __construct(
        private CompanyId $companyId,
    ) {
    }

    public function companyId(): string
    {
        return $this->companyId->value();
    }
}

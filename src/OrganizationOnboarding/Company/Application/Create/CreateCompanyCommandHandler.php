<?php

namespace App\OrganizationOnboarding\Company\Application\Create;

use App\OrganizationOnboarding\Company\Domain\Company;
use App\OrganizationOnboarding\Company\Domain\CompanyRepositoryInterface;
use App\OrganizationOnboarding\Company\Domain\Email;
use App\OrganizationOnboarding\Company\Domain\Name;
use App\OrganizationOnboarding\Company\Domain\OwnerId;
use App\OrganizationOnboarding\Company\Domain\PhoneNumber;

final readonly class CreateCompanyCommandHandler
{
    public function __construct(
        private CompanyRepositoryInterface $companies,
    ) {
    }

    public function handleCompany(CreateCompanyCommand $command): CreateCompanyResult
    {
        $company = Company::create(
            new Name($command->name()),
            OwnerId::fromString($command->ownerId()),
            new Email($command->email()),
            new PhoneNumber($command->phoneNumber())
        );

        $this->companies->save($company);

        return new CreateCompanyResult($company->id());
    }
}

<?php

namespace App\OrganizationOnboarding\Company\Domain;

interface CompanyRepositoryInterface
{
    public function getById(CompanyId $id): ?Company;

    public function getByOwnerId(OwnerId $id): ?array;

    public function save(Company $company): void;

    public function remove(CompanyId $id): void;
}

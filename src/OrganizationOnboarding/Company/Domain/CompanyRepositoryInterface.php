<?php

namespace App\OrganizationOnboarding\Company\Domain;

interface CompanyRepositoryInterface
{
    public function getById(CompanyId $id): ?Company;

    public function getByOwnerId(OwnerId $ownerId): ?Company;

    public function save(Company $company): void;

    public function remove(Company $company): void;
}

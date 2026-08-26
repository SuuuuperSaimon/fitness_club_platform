<?php

declare(strict_types=1);

namespace App\OrganizationOnboarding\Company\Infrastructure\Persistence;

use App\OrganizationOnboarding\Company\Domain\Company;
use App\OrganizationOnboarding\Company\Domain\CompanyId;
use App\OrganizationOnboarding\Company\Domain\CompanyRepositoryInterface;
use App\OrganizationOnboarding\Company\Domain\OwnerId;
use Doctrine\ORM\EntityManagerInterface;

class CompanyRepository implements CompanyRepositoryInterface
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    /**
     * @param CompanyId $id
     *
     * @return Company|null
     * @throws \Doctrine\ORM\Exception\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function getById(CompanyId $id): ?Company
    {
        return $this->entityManager->find(Company::class, $id);
    }

    /**
     * @param OwnerId $ownerId
     *
     * @return Company|null
     */
    public function getByOwnerId(OwnerId $ownerId): ?Company
    {
        return $this->entityManager
            ->getRepository(Company::class)
            ->findOneBy([
                'ownerId' => $ownerId
            ]);
    }

    public function save(Company $company): void
    {
        $this->entityManager->persist($company);
        $this->entityManager->flush();
    }

    public function remove(Company $company): void
    {
        $this->entityManager->remove($company);
        $this->entityManager->flush();
    }
}

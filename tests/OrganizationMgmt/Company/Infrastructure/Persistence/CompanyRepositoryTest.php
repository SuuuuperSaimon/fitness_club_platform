<?php

namespace App\Tests\OrganizationMgmt\Company\Infrastructure\Persistence;

use App\OrganizationOnboarding\Company\Domain\Company;
use App\OrganizationOnboarding\Company\Domain\CompanyRepositoryInterface;
use App\OrganizationOnboarding\Company\Domain\Email;
use App\OrganizationOnboarding\Company\Domain\Name;
use App\OrganizationOnboarding\Company\Domain\OwnerId;
use App\OrganizationOnboarding\Company\Domain\PhoneNumber;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Valorin\Random\Random;

class CompanyRepositoryTest extends KernelTestCase
{
    public function testSavesAndLoadsCompanyById(): void
    {
        self::bootKernel();

        $container = static::getContainer();

        $repository = $container->get(CompanyRepositoryInterface::class);
        $em = $container->get(EntityManagerInterface::class);

        $name = new Name(Random::string(255));
        $ownerId = OwnerId::generate();
        $phoneNumber = new PhoneNumber(Random::string());
        $email = new Email('test@mail.com');

        $expectedCompany = Company::create(
            $name,
            $ownerId,
            $email,
            $phoneNumber
        );

        $connection = $em->getConnection();
        $connection->beginTransaction();

        try {
            $repository->save($expectedCompany);
            $em->clear();

            $company = $repository->getById($expectedCompany->id());

            $this->assertInstanceOf(Company::class, $company);
            $this->assertNotSame($expectedCompany, $company);

            $event = $company->raisedEvent();

            $this->assertNull($event);

            $this->assertEquals($expectedCompany->id(), $company->id());
            $this->assertEquals($expectedCompany->ownerId(), $company->ownerId());
            $this->assertEquals($expectedCompany->name(), $company->name());
            $this->assertEquals($expectedCompany->email(), $company->email());
            $this->assertEquals($expectedCompany->phoneNumber(), $company->phoneNumber());
            $this->assertSame($expectedCompany->companyStatus(), $company->companyStatus());
        } finally {
            if ($connection->isTransactionActive()) {
                $connection->rollBack();
            }

            $em->clear();
        }
    }

    public function testLoadsCompanyByOwnerId(): void
    {
        self::bootKernel();

        $container = static::getContainer();

        $repository = $container->get(CompanyRepositoryInterface::class);
        $em = $container->get(EntityManagerInterface::class);

        $name = new Name(Random::string(255));
        $ownerId = OwnerId::generate();
        $phoneNumber = new PhoneNumber(Random::string());
        $email = new Email('test@mail.com');

        $expectedCompany = Company::create(
            $name,
            $ownerId,
            $email,
            $phoneNumber
        );

        $connection = $em->getConnection();
        $connection->beginTransaction();

        try {
            $repository->save($expectedCompany);
            $em->clear();

            $company = $repository->getByOwnerId($ownerId);

            $this->assertInstanceOf(Company::class, $company);
            $this->assertNotSame($expectedCompany, $company);

            $this->assertEquals($expectedCompany->id(), $company->id());
            $this->assertEquals($expectedCompany->ownerId(), $company->ownerId());
            $this->assertEquals($expectedCompany->name(), $company->name());
            $this->assertEquals($expectedCompany->email(), $company->email());
            $this->assertEquals($expectedCompany->phoneNumber(), $company->phoneNumber());
            $this->assertSame($expectedCompany->companyStatus(), $company->companyStatus());
        } finally {
            if ($connection->isTransactionActive()) {
                $connection->rollBack();
            }

            $em->clear();
        }
    }

    public function testRemoveCompanySuccessful(): void
    {
        self::bootKernel();

        $container = static::getContainer();

        $repository = $container->get(CompanyRepositoryInterface::class);
        $em = $container->get(EntityManagerInterface::class);

        $name = new Name(Random::string(255));
        $ownerId = OwnerId::generate();
        $phoneNumber = new PhoneNumber(Random::string());
        $email = new Email('test@mail.com');

        $company = Company::create(
            $name,
            $ownerId,
            $email,
            $phoneNumber
        );

        $connection = $em->getConnection();
        $connection->beginTransaction();

        try {
            $repository->save($company);
            $repository->remove($company);

            $em->clear();

            $company = $repository->getById($company->id());

            $this->assertNull($company);
        } finally {
            if ($connection->isTransactionActive()) {
                $connection->rollBack();
            }

            $em->clear();
        }
    }
}

<?php

namespace App\Tests\OrganizationMgmt\Company\Application;

use App\OrganizationOnboarding\Company\Application\Create\CreateCompanyCommand;
use App\OrganizationOnboarding\Company\Application\Create\CreateCompanyCommandHandler;
use App\OrganizationOnboarding\Company\Domain\Company;
use App\OrganizationOnboarding\Company\Domain\CompanyRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Valorin\Random\Random;

class CreateCompanyCommandHandlerTest extends TestCase
{
    public function testSuccessful(): void
    {
        $repository = $this->createMock(CompanyRepositoryInterface::class);
        $repository
            ->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Company::class));

        $handler = new CreateCompanyCommandHandler($repository);

        $command = new CreateCompanyCommand(
            name: Random::string(),
            ownerId: Uuid::uuid7()->toString(),
            email: 'test@mail.com',
            phoneNumber: Random::string()
        );

        $result = $handler->handleCompany($command);

        $this->assertNotNull($result->companyId());
    }
}

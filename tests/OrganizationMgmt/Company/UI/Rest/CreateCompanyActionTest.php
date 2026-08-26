<?php

namespace App\Tests\OrganizationMgmt\Company\UI\Rest;

use App\OrganizationOnboarding\Company\Domain\Company;
use App\OrganizationOnboarding\Company\Domain\CompanyId;
use App\OrganizationOnboarding\Company\Domain\CompanyRepositoryInterface;
use App\OrganizationOnboarding\Company\Domain\OwnerId;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class CreateCompanyActionTest extends WebTestCase
{
    public function testCreatesCompany(): void
    {
        $client = static::createClient();

        $repository = $client->getContainer()->get(CompanyRepositoryInterface::class);
        $em = $client->getContainer()->get(EntityManagerInterface::class);

        $connection = $em->getConnection();
        $connection->beginTransaction();


        $requestData = [
            'name' => 'Test Company',
            'ownerId' => OwnerId::generate()->value(),
            'email' => 'company@example.com',
            'phoneNumber' => '+1234567890',
        ];

        try {
            $client->jsonRequest(
                'POST',
                '/api/organization-onboarding/company',
                $requestData
            );

            $em->clear();

            $response = $client->getResponse();

            $this->assertResponseStatusCodeSame(Response::HTTP_OK);

            $responseData = json_decode(
                $response->getContent(),
                associative: true,
                flags: JSON_THROW_ON_ERROR,
            );
            $this->assertArrayHasKey('companyId', $responseData);

            $companyId = CompanyId::fromString($responseData['companyId']);

            $company = $repository->getById($companyId);

            $this->assertInstanceOf(Company::class, $company);
            $this->assertEquals($companyId, $company->id());
            $this->assertSame($requestData['name'], $company->name()->value());
            $this->assertSame($requestData['ownerId'], $company->ownerId()->value());
            $this->assertSame($requestData['email'], $company->email()->value());
            $this->assertSame($requestData['phoneNumber'], $company->phoneNumber()->value());
        } finally {
            if ($connection->isTransactionActive()) {
                $connection->rollBack();
            }

            $em->clear();
        }
    }
}

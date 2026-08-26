<?php

namespace App\Tests\OrganizationMgmt\Comapny\Domain;

use App\OrganizationOnboarding\Company\Domain\Company;
use App\OrganizationOnboarding\Company\Domain\CompanyStatusEnum;
use App\OrganizationOnboarding\Company\Domain\Email;
use App\OrganizationOnboarding\Company\Domain\Event\CompanyCreatedEvent;
use App\OrganizationOnboarding\Company\Domain\Name;
use App\OrganizationOnboarding\Company\Domain\OwnerId;
use App\OrganizationOnboarding\Company\Domain\PhoneNumber;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Valorin\Random\Random;

class CreateCompanyTest extends TestCase
{
    public function testCreateCompany(): void
    {
        $ownerId = OwnerId::fromString(
            Uuid::uuid7()->toString()
        );
        $name = new Name(Random::string());
        $email = new Email('test@mail.com');
        $phone = new PhoneNumber(Random::string());
        $status = CompanyStatusEnum::DRAFT;

        $company = Company::create(
            $name,
            $ownerId,
            $email,
            $phone
        );

        $this->assertInstanceOf(CompanyCreatedEvent::class, $company->raisedEvent());

        $this->assertNotNull($company->id());

        $this->assertEquals($ownerId, $company->ownerId());
        $this->assertEquals($name, $company->name());
        $this->assertEquals($email, $company->email());
        $this->assertEquals($phone, $company->phoneNumber());
        $this->assertEquals($status, $company->companyStatus());
    }
}

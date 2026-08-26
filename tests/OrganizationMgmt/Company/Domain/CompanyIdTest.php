<?php

namespace App\Tests\OrganizationMgmt\Company\Domain;

use App\OrganizationOnboarding\Company\Domain\CompanyId;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Exception\InvalidUuidStringException;
use Ramsey\Uuid\Uuid;
use Valorin\Random\Random;

class CompanyIdTest extends TestCase
{
    public function testSuccessful(): void
    {
        $value = Uuid::uuid4()->toString();

        $companyId = CompanyId::fromString($value);

        $this->assertSame($companyId->value(), $value);
    }

    public function testInvalid(): void
    {
        $this->expectException(InvalidUuidStringException::class);

        CompanyId::fromString(Random::string());
    }
}

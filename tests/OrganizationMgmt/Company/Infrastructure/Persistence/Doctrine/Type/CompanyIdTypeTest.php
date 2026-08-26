<?php

namespace App\Tests\OrganizationMgmt\Company\Infrastructure\Persistence\Doctrine\Type;

use App\OrganizationOnboarding\Company\Domain\CompanyId;
use App\OrganizationOnboarding\Company\Infrastructure\Persistence\Doctrine\Type\CompanyIdType;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Types\Exception\InvalidType;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Uuid;
use Valorin\Random\Random;

class CompanyIdTypeTest extends TestCase
{
    public function testSuccessfulConvertToDoctrine(): void
    {
        $companyId = CompanyId::fromString(Uuid::uuid7()->toString());

        $companyIdType = new CompanyIdType();
        $uuidValue = $companyIdType->convertToDatabaseValue(
            $companyId,
            new PostgreSQLPlatform()
        );

        $this->assertSame($companyId->value(), $uuidValue);
    }

    public function testInvalidConvertToDoctrine(): void
    {
        $companyId = Random::string();

        $this->expectException(InvalidType::class);

        $companyIdType = new CompanyIdType();
        $companyIdType->convertToDatabaseValue(
            $companyId,
            new PostgreSQLPlatform()
        );
    }

    public function testWithNullValueConvertToDoctrine(): void
    {
        $companyIdType = new CompanyIdType();
        $uuidValue = $companyIdType->convertToDatabaseValue(
            null,
            new PostgreSQLPlatform()
        );

        $this->assertNull($uuidValue);
    }

    public function testSuccessfulConvertToDomain(): void
    {
        $expectedValue = Uuid::uuid7()->toString();

        $companyIdType = new CompanyIdType();
        $companyId = $companyIdType->convertToPHPValue(
            $expectedValue,
            new PostgreSQLPlatform()
        );

        $this->assertInstanceOf(CompanyId::class, $companyId);
        $this->assertSame($expectedValue, $companyId->value());
    }

    public function testFailedConvertToDomain(): void
    {
        $companyId = Random::number(1, 50);

        $this->expectException(InvalidType::class);

        $companyIdType = new CompanyIdType();
        $companyIdType->convertToPHPValue(
            $companyId,
            new PostgreSQLPlatform()
        );
    }
}

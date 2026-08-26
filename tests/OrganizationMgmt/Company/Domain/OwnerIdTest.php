<?php

namespace App\Tests\OrganizationMgmt\Company\Domain;

use App\OrganizationOnboarding\Company\Domain\OwnerId;
use PHPUnit\Framework\TestCase;
use Ramsey\Uuid\Exception\InvalidUuidStringException;
use Ramsey\Uuid\Uuid;
use Valorin\Random\Random;

class OwnerIdTest extends TestCase
{
    public function testSuccessful(): void
    {
        $value = Uuid::uuid4()->toString();

        $companyId = OwnerId::fromString($value);

        $this->assertEquals($value, $companyId->value());
    }

    public function testInvalid(): void
    {
        $this->expectException(InvalidUuidStringException::class);

        OwnerId::fromString(Random::string());
    }
}

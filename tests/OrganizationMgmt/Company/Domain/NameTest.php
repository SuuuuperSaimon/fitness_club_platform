<?php

namespace App\Tests\OrganizationMgmt\Company\Domain;

use App\OrganizationOnboarding\Company\Domain\Name;
use PHPUnit\Framework\TestCase;
use Valorin\Random\Random;

class NameTest extends TestCase
{
    public function testSuccessful(): void
    {
        $value = Random::string();

        $name = new Name($value);

        $this->assertSame($value, $name->value());
    }

    public function testFailedWithWrongLength(): void
    {
        $value = Random::string(256);

        $this->expectException(\DomainException::class);

        new Name($value);
    }
}

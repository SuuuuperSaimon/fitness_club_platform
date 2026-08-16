<?php

namespace App\Tests\OrganizationMgmt\Company\Application;

use App\OrganizationOnboarding\Company\Application\Create\CreateCompanyCommand;
use PHPUnit\Framework\TestCase;
use Valorin\Random\Random;

class CreateCompanyCommandTest extends TestCase
{
    public function testSuccessful(): void
    {
        $name = Random::string();
        $ownerId = Random::string();
        $email = Random::string();
        $phone = Random::string();

        $command = new CreateCompanyCommand(
            $name,
            $ownerId,
            $email,
            $phone
        );

        $this->assertEquals($name, $command->name());
        $this->assertEquals($ownerId, $command->ownerId());
        $this->assertEquals($email, $command->email());
        $this->assertEquals($phone, $command->phoneNumber());
    }
}

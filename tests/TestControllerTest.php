<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class TestControllerTest extends WebTestCase
{
    public function testHealthCheckReturnsSuccessfulResponse(): void
    {
        $client = self::createClient();

        $requestData = [
            'name' => 'test-name',
            'address' => 'test-adress',
            'email' => 'test-email',
        ];

        $client->request('GET', '/api/index', $requestData);

        $this->assertResponseIsSuccessful();
    }
}

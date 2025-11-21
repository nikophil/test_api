<?php

namespace App\Tests;

use App\Tests\Factory\SomeEntityFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class SomeDTOForCreationTest extends WebTestCase
{
    use Factories;
    use ResetDatabase;

    public function testPostCreatesEntity(): void
    {
        $client = static::createClient();

        $payload = [
            'myAwesomeString' => 'created-by-test'
        ];

        $client->request(
            'POST',
            '/api/some_dto_for_create',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode($payload)
        );

        $this->assertResponseStatusCodeSame(201);

        SomeEntityFactory::assert()->count(1, ['someString' => 'created-by-test']);
    }
}


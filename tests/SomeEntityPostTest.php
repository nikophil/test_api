<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\Tests\Factory\SomeEntityFactory;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class SomeEntityPostTest extends WebTestCase
{
    use Factories;
    use ResetDatabase;

    public function testPostCreatesEntity(): void
    {
        $client = static::createClient();

        $payload = [
            'someString' => 'created-by-test'
        ];

        $client->request(
            'POST',
            '/api/some_entities',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode($payload)
        );

        $this->assertResponseStatusCodeSame(201);

        SomeEntityFactory::assert()->count(1, ['someString' => 'created-by-test']);
    }
}


<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\Tests\Factory\SomeEntityFactory;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class SomeEntityPutTest extends WebTestCase
{
    use Factories;
    use ResetDatabase;

    public function testPutUpdatesEntity(): void
    {
        $client = static::createClient();

        $entity = SomeEntityFactory::createOne();

        $payload = [
            'someString' => 'updated-by-test'
        ];

        $client->request(
            'PUT',
            '/api/some_entities/'.$entity->id,
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode($payload)
        );

        $this->assertResponseStatusCodeSame(200);

        SomeEntityFactory::assert()->count(1, ['someString' => 'updated-by-test']);
    }
}


<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\Tests\Factory\SomeEntityFactory;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

/**
 * Dans ce test, le soucis c'est qu'il ne dénormalize pas l'id de l'url dans le DTO
 */
class SomeEntityPutTest extends WebTestCase
{
    use Factories;
    use ResetDatabase;

    public function testPutUpdatesEntity(): void
    {
        $client = static::createClient();
        $client->catchExceptions(false);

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


<?php

namespace App\Tests;

use App\Tests\Factory\SomeEntityFactory;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

/**
 * Dans ce test, le soucis c'est qu'il ne trouve pas de provider. Mais il n'y a pas un provider qui deserialize automatiquement ?
 */
class SomeDTOForUpdateTest extends WebTestCase
{
    use Factories;
    use ResetDatabase;

    public function testPostCreatesEntity(): void
    {
        $client = static::createClient();
        $client->catchExceptions(false);

        $entity = SomeEntityFactory::createOne();

        $payload = [
            'someString' => 'updated-by-test'
        ];

        $client->request(
            'PUT',
            '/api/some_dto_for_updates/'.$entity->id,
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode($payload)
        );

        $this->assertResponseStatusCodeSame(200);

        SomeEntityFactory::assert()->count(1, ['someString' => 'updated-by-test']);
    }
}


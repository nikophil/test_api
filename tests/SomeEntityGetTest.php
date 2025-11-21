<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Zenstruck\Foundry\Factory;
use App\Tests\Factory\SomeEntityFactory;
use Zenstruck\Foundry\Test\Factories;
use Zenstruck\Foundry\Test\ResetDatabase;

class SomeEntityGetTest extends WebTestCase
{
    use Factories;
    use ResetDatabase;

    public function testGetItemReturns200(): void
    {
        $client = static::createClient();

        $entity = SomeEntityFactory::createOne();

        $client->request('GET', '/api/some_entities/'.$entity->id);

        $this->assertResponseStatusCodeSame(200);
        $this->assertStringContainsString((string)$entity->someString, $client->getResponse()->getContent());
    }
}


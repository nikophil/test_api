<?php

namespace App\Tests\Factory;

use App\Entity\SomeEntity;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

final class SomeEntityFactory extends PersistentObjectFactory
{
    protected function defaults(): array
    {
        return [
            'someString' => self::faker()->sentence(3),
        ];
    }

    public static function class(): string
    {
        return SomeEntity::class;
    }
}


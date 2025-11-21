<?php

namespace App\Entity;

use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use App\ApiResource\SomeEntityInputCreate;
use App\ApiResource\SomeEntityInputUpdate;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[Get]
#[Post(input: SomeEntityInputCreate::class, messenger: true)]
#[Put(input: SomeEntityInputUpdate::class, messenger: true)]
class SomeEntity
{
    #[ORM\Column()]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    public ?int $id = null;

    public function __construct(
        #[ORM\Column()]
        public ?string $someString = null
    ) {
    }
}

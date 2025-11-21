<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\SomeEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SomeEntityCreateHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function __invoke(SomeEntityInputCreate $command): SomeEntity
    {
        $someEntity = new SomeEntity(
            someString: $command->someString,
        );

        $this->entityManager->persist($someEntity);
        $this->entityManager->flush();

        return $someEntity;
    }
}

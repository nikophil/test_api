<?php

namespace App\ApiResource;

use App\Entity\SomeEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SomeDTOForCreationHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function __invoke(SomeDTOForCreation $command): SomeEntity
    {
        $someEntity = new SomeEntity(
            someString: $command->myAwesomeString,
        );

        $this->entityManager->persist($someEntity);
        $this->entityManager->flush();

        return $someEntity;
    }
}

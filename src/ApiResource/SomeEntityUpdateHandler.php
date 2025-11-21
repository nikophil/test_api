<?php

namespace App\ApiResource;

use App\Entity\SomeEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SomeEntityUpdateHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function __invoke(SomeEntityInputUpdate $command): void
    {
        $someEntity = $this->entityManager->getRepository(SomeEntity::class)->find($command->id);

        $someEntity->someString = $command->someString;

        $this->entityManager->flush();
    }
}

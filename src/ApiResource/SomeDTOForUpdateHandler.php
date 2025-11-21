<?php

namespace App\ApiResource;

use App\Entity\SomeEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class SomeDTOForUpdateHandler
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function __invoke(SomeDTOForUpdate $command): SomeEntity
    {
        $someEntity = $this->entityManager->getRepository(SomeEntity::class)->find($command->id);

        $someEntity->someString = $command->myAwesomeString;

        $this->entityManager->flush();

        return $someEntity;
    }
}

<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\Put;

#[Put(uriTemplate: '/some_dto_for_updates/{id}', messenger: true)]
class SomeDTOForUpdate
{
    public ?int $id = null; // ici, je voudrais avoir l'id qui soit rempli automatiquement par api-platform

    public string $myAwesomeString;
}

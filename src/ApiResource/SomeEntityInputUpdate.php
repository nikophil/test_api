<?php

namespace App\ApiResource;

class SomeEntityInputUpdate
{
    public ?int $id = null; // ici, je voudrais avoir l'id qui soit rempli automatiquement par api-platform

    public ?string $someString = null;

}

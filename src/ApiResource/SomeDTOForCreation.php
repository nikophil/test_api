<?php

namespace App\ApiResource;

use ApiPlatform\Metadata\Post;

#[Post(uriTemplate: '/some_dto_for_create', messenger: true)]
class SomeDTOForCreation
{
    public string $myAwesomeString;
}

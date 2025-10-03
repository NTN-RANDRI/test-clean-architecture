<?php

namespace App\Application\DTOs\Post;

class PostOutputDTO
{

    public function __construct(
        public int $id,
        public string $title,
        public string $content
    )
    {}

}
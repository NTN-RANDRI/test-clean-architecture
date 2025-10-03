<?php

namespace App\Application\DTOs\Post;

class PostInputDTO
{

    public function __construct(
        public string $title,
        public string $content
    )
    {}

}
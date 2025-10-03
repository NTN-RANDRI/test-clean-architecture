<?php

namespace App\Application\UseCases\Post;

use App\Application\DTOs\Post\PostInputDTO;
use App\Application\DTOs\Post\PostOutputDTO;
use App\Domain\Entities\Post;
use App\Domain\Repositories\PostRepositoryInterface;

class CreatePost
{

    public function __construct(private PostRepositoryInterface $postRepositoryInterface)
    {}

    public function execute(PostInputDTO $postInput): PostOutputDTO
    {
        $post = new Post(null, $postInput->title, $postInput->content);
        $post = $this->postRepositoryInterface->create($post);

        return new PostOutputDTO($post->getId(), $post->getTitle(), $post->getContent());
    }

}
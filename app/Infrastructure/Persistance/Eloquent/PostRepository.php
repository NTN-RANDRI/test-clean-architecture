<?php

namespace App\Infrastructure\Persistance\Eloquent;

use App\Domain\Entities\Post;
use App\Domain\Repositories\PostRepositoryInterface;
use App\Models\Post as PostModel;

class PostRepository implements PostRepositoryInterface
{

    public function create(Post $post): Post
    {
        $postModel = PostModel::create([
            'title' => $post->getTitle(),
            'content' => $post->getContent()
        ]);

        return new Post($postModel->id, $postModel->title, $postModel->content);
    }

}
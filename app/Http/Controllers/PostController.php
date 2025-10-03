<?php

namespace App\Http\Controllers;

use App\Application\DTOs\Post\PostInputDTO;
use App\Application\UseCases\Post\CreatePost;
use App\Http\Requests\Post\CreatePostRequest;

class PostController extends Controller
{

    public function __construct(
        private CreatePost $createPost
    )
    {}

    public function store(CreatePostRequest $request)
    {
        $validated = $request->validated();

        $inputDTO = new PostInputDTO(
            title: $validated['title'],
            content: $validated['content']
        );

        $outputDTO = $this->createPost->execute($inputDTO);

        return response()->json($outputDTO, 201);
    }

}

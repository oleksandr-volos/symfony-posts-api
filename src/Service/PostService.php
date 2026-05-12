<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\Input\Post\StorePostInputDTO;
use App\DTO\Input\Post\UpdatePostInputDTO;
use App\Entity\Post;
use App\Factory\PostFactory;
use App\Repository\PostRepository;

class PostService
{
    public function __construct(
        private readonly PostRepository $postRepository,
        private readonly PostFactory $postFactory
    ) {
    }

    public function index(): array
    {
        return $this->postRepository->findAll();
    }

    public function store(StorePostInputDTO $storePostInputDTO): Post
    {
        $post = $this->postFactory->makePost($storePostInputDTO);
        return $this->postRepository->save($post);
    }

    public function update(Post $post, UpdatePostInputDTO $updatePostInputDTO): Post
    {
        $post = $this->postFactory->editPost($post, $updatePostInputDTO);
        return $this->postRepository->save($post);
    }

    public function destroy(Post $post): void
    {
        $this->postRepository->destroy($post);
    }
}

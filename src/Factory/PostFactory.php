<?php

declare(strict_types=1);

namespace App\Factory;

use App\DTO\Input\Post\StorePostInputDTO;
use App\DTO\Input\Post\UpdatePostInputDTO;
use App\DTO\Output\Post\PostOutputDTO;
use App\Entity\Category;
use App\Entity\Post;
use Doctrine\ORM\EntityManagerInterface;

class PostFactory
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function makePost(StorePostInputDTO $storePostInputDTO): Post
    {
        $category = $this->entityManager->getReference(Category::class, $storePostInputDTO->categoryId);
        $post = new Post();

        $post->setTitle($storePostInputDTO->title);
        $post->setDescription($storePostInputDTO->description);
        $post->setContent($storePostInputDTO->content);
        $post->setPublishedAt($storePostInputDTO->publishedAt);
        $post->setStatus((int) $storePostInputDTO->status);
        $post->setCategory($category);

        return $post;
    }

    public function editPost(Post $post, UpdatePostInputDTO $storePostInputDTO): Post
    {
        $category = $this->entityManager->getReference(Category::class, $storePostInputDTO->categoryId);

        $post->setTitle($storePostInputDTO->title);
        $post->setDescription($storePostInputDTO->description);
        $post->setContent($storePostInputDTO->content);
        $post->setPublishedAt($storePostInputDTO->publishedAt);
        $post->setStatus((int) $storePostInputDTO->status);
        $post->setCategory($category);

        return $post;
    }

    public function makeStorePostInputDTO(array $data): StorePostInputDTO
    {
        $post = new StorePostInputDTO();

        $post->title = $data['title'] ?? null;
        $post->description = $data['description'] ?? null;
        $post->content = $data['content'] ?? null;
        $post->publishedAt = !empty($data['published_at']) ? new \DateTimeImmutable($data['published_at']) : null;
        $post->status = (int) $data['status']  ?? null;
        $post->categoryId =  $data['category_id'] ?? null;

        return $post;
    }

    public function makeUpdatePostInputDTO(array $data): UpdatePostInputDTO
    {
        $post = new UpdatePostInputDTO();

        $post->title = $data['title'] ?? null;
        $post->description = $data['description'] ?? null;
        $post->content = $data['content'] ?? null;
        $post->publishedAt = !empty($data['published_at']) ? new \DateTimeImmutable($data['published_at']) : null;
        $post->status = (int) $data['status']  ?? null;
        $post->categoryId =  $data['category_id'] ?? null;

        return $post;
    }

    public function makePostOutputDTO(Post $post): PostOutputDTO
    {
        $postOutputDTO = new PostOutputDTO();
        $postOutputDTO->id = $post->getId();
        $postOutputDTO->title = $post->getTitle();
        $postOutputDTO->description = $post->getDescription();;
        $postOutputDTO->content = $post->getContent();
        $postOutputDTO->publishedAt =$post->getPublishedAt();
        $postOutputDTO->status = $post->getStatus();
        $postOutputDTO->category = $post->getCategory();

        return $postOutputDTO;
    }

    public function makePostOutputDTOList(array $posts): array
    {
        return array_map(fn (Post $post) => $this->makePostOutputDTO($post), $posts);
    }
}

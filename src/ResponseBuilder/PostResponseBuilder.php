<?php

declare(strict_types=1);

namespace App\ResponseBuilder;

use App\Entity\Post;
use App\Factory\PostFactory;
use App\Resource\PostResource;
use Symfony\Component\HttpFoundation\JsonResponse;

class PostResponseBuilder
{
    public function __construct(
        private readonly PostResource $postResource,
        private readonly PostFactory  $postFactory,
    ) {
    }

    public function storePostResponse(
        Post  $post,
        int   $status = 200,
        array $headers = [],
        bool  $isJson = true
    ): JsonResponse
    {
        $postOutputDTO = $this->postFactory->makePostOutputDTO($post);
        $postResource = $this->postResource->postItem($postOutputDTO);

        return new JsonResponse($postResource, $status, $headers, $isJson);
    }

    public function indexPostResponse(
        array $posts,
        int   $status = 200,
        array $headers = [],
        bool  $isJson = true
    ): JsonResponse
    {
        $postOutputDTOList = $this->postFactory->makePostOutputDTOList($posts);
        $postResource = $this->postResource->postCollection($postOutputDTOList);

        return new JsonResponse($postResource, $status, $headers, $isJson);
    }

    public function showPostResponse(
        Post  $post,
        int   $status = 200,
        array $headers = [],
        bool  $isJson = true
    ): JsonResponse
    {
        $postOutputDTO = $this->postFactory->makePostOutputDTO($post);
        $postResource = $this->postResource->postItem($postOutputDTO);

        return new JsonResponse($postResource, $status, $headers, $isJson);
    }

    public function updatePostResponse(
        Post  $post,
        int   $status = 200,
        array $headers = [],
        bool  $isJson = true
    ): JsonResponse
    {
        $postOutputDTO = $this->postFactory->makePostOutputDTO($post);
        $postResource = $this->postResource->postItem($postOutputDTO);

        return new JsonResponse($postResource, $status, $headers, $isJson);
    }

    public function destroyPostResponse(int $status = 200, array $headers = []): JsonResponse
    {
        return new JsonResponse(['message' => 'success'], $status, $headers);
    }
}

<?php

namespace App\Controller;

use App\DTOValidator\PostDTOValidator;
use App\Entity\Post;
use App\Factory\PostFactory;
use App\ResponseBuilder\PostResponseBuilder;
use App\Service\PostService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class PostController extends AbstractController
{
    public function __construct(
        private PostDTOValidator       $postValidator,
        private PostService            $postService,
        private PostResponseBuilder    $postResponseBuilder,
        private PostFactory            $postFactory,
    ) {
    }

    #[Route('/api/posts', name: 'posts_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $posts = $this->postService->index();
        return $this->postResponseBuilder->indexPostResponse($posts);
    }

    #[Route('/api/posts/{post}', name: 'posts_show', methods: ['GET'])]
    public function show(Post $post): JsonResponse
    {
        return $this->postResponseBuilder->showPostResponse($post);
    }

    #[Route('/api/posts', name: 'posts_store', methods: ['POST'])]
    public function store(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $storePostInputDTO = $this->postFactory->makeStorePostInputDTO($data);
        $this->postValidator->validate($storePostInputDTO);
        $post = $this->postService->store($storePostInputDTO);

        return $this->postResponseBuilder->storePostResponse($post);
    }

    #[Route('/api/posts/{post}', name: 'posts_update', methods: ['PATCH'])]
    public function update(Post $post, Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $updatePostInputDTO = $this->postFactory->makeUpdatePostInputDTO($data);
        $this->postValidator->validate($updatePostInputDTO);
        $post = $this->postService->update($post, $updatePostInputDTO);

        return $this->postResponseBuilder->updatePostResponse($post);
    }

    #[Route('/api/posts/{post}', name: 'posts_destroy', methods: ['DELETE'])]
    public function destroy(Post $post): JsonResponse
    {
        $this->postService->destroy($post);
        return $this->postResponseBuilder->destroyPostResponse();
    }
}

<?php

namespace App\Repository;

use App\Entity\Post;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;

class PostRepository extends ServiceEntityRepository
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        ManagerRegistry $registry
    ) {
        parent::__construct($registry, Post::class);
    }

    public function save(Post $post, bool $isFlush = true): Post
    {
        $this->entityManager->persist($post);

        if ($isFlush) {
            $this->entityManager->flush();
        }

        return $post;
    }

    public function destroy(Post $post, bool $isFlush = true): void
    {
        $this->entityManager->remove($post);

        if ($isFlush) {
            $this->entityManager->flush();
        }
    }
}

<?php

namespace App\Command;

use App\Entity\User;
use App\Factory\PostFactory;
use App\ResponseBuilder\PostResponseBuilder;
use App\Service\PostService;
use App\DTOValidator\PostDTOValidator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'go',
    description: 'Add a short description for your command',
)]
class GoCommand extends Command
{
    public function __construct(
        private PostDTOValidator       $postValidator,
        private PostService            $postService,
        private PostResponseBuilder    $postResponseBuilder,
        private PostFactory            $postFactory,
        private UserPasswordHasherInterface $userPasswordHasher,
        private EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $data = [
            'email' => 'test@gmail.com',
            'password' => '123123',
        ];

        $user = new User();
        $user->setEmail($data['email']);
        $user->setPassword($this->userPasswordHasher->hashPassword($user, $data['password']));

        $this->entityManager->persist($user);
        $this->entityManager->flush();


//        $data = [
//            'title' => 'Go',
//            'description' => 'Add a short description for your command',
//            'content' => 'Add a short description for your command',
//            'status' => 2,
//            'published_at' => '2026-01-01',
//            'category_id' => 100,
//        ];
//
//        $storePostInputDTO = $this->postFactory->makeStorePostInputDTO($data);
//
//        $this->postValidator->validate($storePostInputDTO);
//
//        $post = $this->postService->store($storePostInputDTO);
//
//        $post = $this->postResponseBuilder->storePostResponse($post);
//
//        dd($post);

        return Command::SUCCESS;
    }
}

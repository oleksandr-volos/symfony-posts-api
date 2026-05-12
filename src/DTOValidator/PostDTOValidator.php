<?php

declare(strict_types=1);

namespace App\DTOValidator;

use App\DTO\Input\Post\StorePostInputDTO;
use App\DTO\Input\Post\UpdatePostInputDTO;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use App\Exception\ValidateException;

class PostDTOValidator
{
    public function __construct(
        private readonly ValidatorInterface $validator
    ) {
    }

    public function validate(StorePostInputDTO|UpdatePostInputDTO $post): void
    {
        $errors = $this->validator->validate($post);

        if (count($errors) > 0) {
            $messages = [];

            foreach ($errors as $error) {
                $messages[$error->getPropertyPath()] = $error->getMessage();
            }

            throw new ValidateException($messages);
        }
    }
}

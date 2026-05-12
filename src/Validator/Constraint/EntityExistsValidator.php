<?php

declare(strict_types=1);

namespace App\Validator\Constraint;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class EntityExistsValidator extends ConstraintValidator
{
    public function __construct(
        private EntityManagerInterface $entityManager,
    ) {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
       $category = $this->entityManager->getRepository($constraint->entity)->findOneBy(['id' => $value]);

       if (!$category) {
           $this->context->buildViolation($constraint->message)
               ->setParameter('{{ entity }}', $constraint->entity)
               ->setParameter('{{ id }}', (string)$value)
               ->addViolation();
       }
    }
}

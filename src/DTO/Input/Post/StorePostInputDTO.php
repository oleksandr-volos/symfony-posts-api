<?php

declare(strict_types=1);

namespace App\DTO\Input\Post;

use App\Entity\Category;
use App\Validator\Constraint\EntityExists;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\DBAL\Types\Types;

class StorePostInputDTO
{
    #[Assert\NotBlank(allowNull: null, normalizer: 'trim')]
    #[Assert\Length(min: 1, max: 255)]
    public ?string $title = null;

    #[Assert\NotBlank(allowNull: true, normalizer: 'trim')]
    public ?string $description = null;

    #[Assert\NotBlank(allowNull: true, normalizer: 'trim')]
    public ?string $content = null;

    #[Assert\Type(\DateTimeImmutable::class)]
    public ?\DateTimeImmutable $publishedAt = null;

    #[Assert\NotNull]
    #[Assert\Type(type: Types::INTEGER)]
    public ?int $status = null;

    #[Assert\NotNull]
    #[EntityExists(entity: Category::class)]
    public ?int $categoryId = null;
}

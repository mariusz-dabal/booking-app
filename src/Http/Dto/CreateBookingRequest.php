<?php

declare(strict_types=1);

namespace App\Http\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class CreateBookingRequest
{
    #[Assert\NotBlank]
    #[Assert\DateTime(format: \DateTimeInterface::ATOM)]
    public string $scheduledAt;

    #[Assert\NotBlank]
    #[Assert\Length(max: 255)]
    public string $address;

    /**
     * @var list<string>
     */
    #[Assert\NotNull]
    #[Assert\Count(min: 1)]
    #[Assert\All([
        new Assert\Type('string'),
        new Assert\NotBlank(),
        new Assert\Length(max: 80),
    ])]
    public array $tasks = [];

    #[Assert\Length(max: 2000)]
    public ?string $notes = null;
}

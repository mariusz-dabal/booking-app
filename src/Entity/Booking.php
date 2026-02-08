<?php

namespace App\Entity;

use App\Repository\BookingRepository;
use DateTimeImmutable;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BookingRepository::class)]
class Booking
{
    public const STATUS_REQUESTED = 'requested';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private int $id;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn]
    private User $customer;

    #[ORM\Column]
    private DateTimeImmutable $scheduledAt;

    #[ORM\Column(length: 255)]
    private string $address;

    #[ORM\Column]
    private array $tasks;

    #[ORM\Column(length: 255)]
    private string $status = self::STATUS_REQUESTED;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $notes;

    /**
     * @param User $customer
     * @param DateTimeImmutable $scheduledAt
     * @param string $address
     * @param array $tasks
     * @param string|null $notes
     */
    public function __construct(User $customer, DateTimeImmutable $scheduledAt, string $address, array $tasks, ?string $notes)
    {
        $this->customer = $customer;
        $this->scheduledAt = $scheduledAt;
        $this->address = $address;
        $this->tasks = $tasks;
        $this->notes = $notes;
    }


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCustomer(): User
    {
        return $this->customer;
    }


    public function getScheduledAt(): DateTimeImmutable
    {
        return $this->scheduledAt;
    }

    public function getAddress(): string
    {
        return $this->address;
    }

    public function getTasks(): array
    {
        return $this->tasks;
    }

    public function setTasks(array $tasks): static
    {
        $this->tasks = $tasks;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }
}

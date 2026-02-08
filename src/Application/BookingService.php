<?php

declare(strict_types=1);

namespace App\Application;

use App\Entity\Booking;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class BookingService
{
    public function __construct(private readonly EntityManagerInterface $em) {}

    /**
     * @param list<string> $tasks
     */
    public function create(
        User $customer,
        \DateTimeImmutable $scheduledAt,
        string $address,
        array $tasks,
        ?string $notes,
    ): Booking {
        if ($scheduledAt <= new \DateTimeImmutable('now')) {
            throw new \InvalidArgumentException('scheduledAt must be in the future.');
        }

        $booking = new Booking($customer, $scheduledAt, $address, $tasks, $notes);
        $this->em->persist($booking);
        $this->em->flush();

        return $booking;
    }
}

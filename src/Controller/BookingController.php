<?php

declare(strict_types=1);

namespace App\Controller;

use App\Application\BookingService;
use App\Entity\Booking;
use App\Http\Dto\CreateBookingRequest;
use App\Security\CurrentUser;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class BookingController
{
    #[Route('/bookings', name: 'booking_create', methods: ['POST'])]
    public function create(
        Request $request,
        SerializerInterface $serializer,
        ValidatorInterface $validator,
        CurrentUser $currentUser,
        BookingService $service,
    ): JsonResponse {
        /** @var CreateBookingRequest $dto */
        $dto = $serializer->deserialize($request->getContent(), CreateBookingRequest::class, 'json');

        $errors = $validator->validate($dto);
        if (\count($errors) > 0) {
            $out = [];
            foreach ($errors as $e) {
                $out[] = ['field' => $e->getPropertyPath(), 'message' => $e->getMessage()];
            }
            return new JsonResponse(['errors' => $out], 422);
        }

        try {
            $scheduledAt = new \DateTimeImmutable($dto->scheduledAt);
            $booking = $service->create(
                $currentUser->get(),
                $scheduledAt,
                $dto->address,
                $dto->tasks,
                $dto->notes,
            );
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse(['errors' => [['field' => 'scheduledAt', 'message' => $e->getMessage()]]], 422);
        }

        return new JsonResponse($this->toArray($booking), 201);
    }

    #[Route('/bookings/{id}', name: 'booking_get', methods: ['GET'])]
    public function getOne(
        int $id,
        CurrentUser $currentUser,
        EntityManagerInterface $em,
    ): JsonResponse {
        $booking = $em->find(Booking::class, $id);
        if (!$booking) {
            throw new NotFoundHttpException('Booking not found.');
        }

        if ($booking->getCustomer()->getId() !== $currentUser->get()->getId()) {
            throw new AccessDeniedHttpException('Not your booking.');
        }

        return new JsonResponse($this->toArray($booking));
    }

    #[Route('/bookings', name: 'booking_list', methods: ['GET'])]
    public function listMine(
        CurrentUser $currentUser,
        EntityManagerInterface $em,
    ): JsonResponse {
        $qb = $em->createQueryBuilder();
        $bookings = $qb
            ->select('b')
            ->from(Booking::class, 'b')
            ->where('b.customer = :u')
            ->setParameter('u', $currentUser->get())
            ->orderBy('b.id', 'DESC')
            ->getQuery()
            ->getResult();

        $out = array_map(fn (Booking $b) => $this->toArray($b), $bookings);

        return new JsonResponse(['items' => $out]);
    }

    private function toArray(Booking $b): array
    {
        return [
            'id' => $b->getId(),
            'scheduledAt' => $b->getScheduledAt()->format(\DateTimeInterface::ATOM),
            'address' => $b->getAddress(),
            'tasks' => $b->getTasks(),
            'status' => $b->getStatus(),
            'notes' => $b->getNotes(),
        ];
    }
}

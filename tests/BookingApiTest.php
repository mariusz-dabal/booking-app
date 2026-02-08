<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class BookingApiTest extends WebTestCase
{
    public function testCreateAndFetchBooking(): void
    {
        $client = static::createClient();

        /** @var EntityManagerInterface $em */
        $em = static::getContainer()->get(EntityManagerInterface::class);

        $user = new User();
        $user->setEmail('test@example.com');
        $user->setPassword('password');
        $em->persist($user);
        $em->flush();

        $payload = [
            'scheduledAt' => (new \DateTimeImmutable('+2 days'))->format(\DateTimeInterface::ATOM),
            'address' => 'Szczecin, Example Street 1',
            'tasks' => ['vacuum', 'windows'],
            'notes' => 'Bring your own supplies',
        ];

        $client->request(
            'POST',
            '/bookings',
            server: ['HTTP_X_USER_ID' => (string) $user->getId()],
            content: json_encode($payload, JSON_THROW_ON_ERROR),
        );

        self::assertResponseStatusCodeSame(201);

        $data = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertArrayHasKey('id', $data);

        $id = $data['id'];

        $client->request(
            'GET',
            '/bookings/' . $id,
            server: ['HTTP_X_USER_ID' => (string) $user->getId()],
        );

        self::assertResponseIsSuccessful();
        $fetched = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame($payload['address'], $fetched['address']);
        self::assertSame($payload['tasks'], $fetched['tasks']);
        self::assertSame('requested', $fetched['status']);
    }

//    public function testCannotFetchOtherUsersBooking(): void
//    {
//        $client = static::createClient();
//
//        /** @var EntityManagerInterface $em */
//        $em = static::getContainer()->get(EntityManagerInterface::class);
//
//        $u1 = new User('u1@example.com');
//        $u2 = new User('u2@example.com');
//        $em->persist($u1);
//        $em->persist($u2);
//        $em->flush();
//
//        $client->request(
//            'POST',
//            '/bookings',
//            server: ['HTTP_X_USER_ID' => (string) $u1->getId()],
//            content: json_encode([
//                'scheduledAt' => (new \DateTimeImmutable('+2 days'))->format(\DateTimeInterface::ATOM),
//                'address' => 'Address',
//                'tasks' => ['vacuum'],
//            ], JSON_THROW_ON_ERROR),
//        );
//
//        self::assertResponseStatusCodeSame(201);
//        $created = json_decode($client->getResponse()->getContent(), true, 512, JSON_THROW_ON_ERROR);
//
//        $client->request(
//            'GET',
//            '/bookings/' . $created['id'],
//            server: ['HTTP_X_USER_ID' => (string) $u2->getId()],
//        );
//
//        self::assertResponseStatusCodeSame(403);
//    }
}

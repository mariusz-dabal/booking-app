<?php

declare(strict_types=1);

namespace App\Security;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Doctrine\ORM\OptimisticLockException;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

final class CurrentUser
{
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly EntityManagerInterface $em,
    ) {}

    /**
     * @throws OptimisticLockException
     * @throws ORMException
     */
    public function get(): User
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request) {
            throw new UnauthorizedHttpException('none', 'No request context.');
        }

        $id = $request->headers->get('X-User-Id');
        if ($id === null || $id === '') {
            throw new UnauthorizedHttpException('none', 'Missing X-User-Id header.');
        }

        $user = $this->em->find(User::class, (int) $id);
        if (!$user) {
            throw new UnauthorizedHttpException('none', 'Unknown user.');
        }

        return $user;
    }
}

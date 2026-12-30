<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;
use App\Manager\UserManagerInterface;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
final class UserRepository extends ServiceEntityRepository implements UserRepositoryInterface
{
    public function __construct(
        ManagerRegistry $registry,
        private readonly UserManagerInterface $userManager,
    ) {
        parent::__construct($registry, User::class);
    }

    /**
     * Entry point used by Symfony (EntityUserProvider) to rehash passwords on login.
     * The actual logic lives in the UserManager.
     */
    public function upgradePassword(PasswordAuthenticatedUserInterface $user, string $newHashedPassword): void
    {
        $this->userManager->upgradePassword($user, $newHashedPassword);
    }
}

<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;
use App\Manager\UserManager;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

/**
 * @extends ServiceEntityRepository<User>
 */
final class UserRepository extends ServiceEntityRepository implements PasswordUpgraderInterface
{
    public function __construct(
        ManagerRegistry $registry,
        private readonly UserManager $userManager,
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

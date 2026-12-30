<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\User;
use App\Security\Enum\UserRoleEnum;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class AppFixtures extends Fixture
{
    public const string ADMIN_EMAIL = 'admin@patiss.local';
    public const string ADMIN_PASSWORD = 'admin1234';

    public const string USER_EMAIL = 'user@patiss.local';
    public const string USER_PASSWORD = 'user1234';

    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $admin = new User()
            ->setEmail(self::ADMIN_EMAIL)
            ->setFirstName('Admin')
            ->setLastName('Patiss')
            ->setRoles([UserRoleEnum::Admin])
            ->setIsVerified(true)
        ;
        $admin->setPassword($this->passwordHasher->hashPassword($admin, self::ADMIN_PASSWORD));
        $manager->persist($admin);

        $user = new User()
            ->setEmail(self::USER_EMAIL)
            ->setFirstName('Jeanne')
            ->setLastName('Dupont')
            ->setPhone('0612345678')
            ->setIsVerified(true)
        ;
        $user->setPassword($this->passwordHasher->hashPassword($user, self::USER_PASSWORD));
        $manager->persist($user);

        $manager->flush();
    }
}

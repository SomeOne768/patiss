<?php

declare(strict_types=1);

namespace App\Manager;

use App\Entity\User;
use Symfony\Component\Security\Core\User\PasswordUpgraderInterface;

interface UserManagerInterface extends PasswordUpgraderInterface
{
    public function save(User $user, bool $flush = true): void;

    public function remove(User $user, bool $flush = true): void;
}

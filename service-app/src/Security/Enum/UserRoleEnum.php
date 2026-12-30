<?php

declare(strict_types=1);

namespace App\Security\Enum;

use function array_map;

enum UserRoleEnum: string
{
    case User = 'ROLE_USER';
    case SellerAmateur = 'ROLE_SELLER_AMATEUR';
    case SellerPro = 'ROLE_SELLER_PRO';
    case Admin = 'ROLE_ADMIN';

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $role): string => $role->value, self::cases());
    }
}

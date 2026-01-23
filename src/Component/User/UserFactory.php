<?php

declare(strict_types=1);

namespace App\Component\User;

use App\Entity\User;
class UserFactory
{
    public function create(
        string $fullName,
        string $surname,
        int $age,
    ): User
    {
        $user = new User();

        $user->setFullname($fullName);
        $user->setSurname($surname);
        $user->setAge($age);

        return $user;
    }
}

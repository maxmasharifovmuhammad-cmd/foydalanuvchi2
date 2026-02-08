<?php

declare(strict_types=1);

namespace App\Component\User;

use App\Entity\User;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFactory
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function create(
        string $fullName,
        string $surname,
        int $age,
        string $password,
        string $email,
    ): User
    {
        $user = new User();

        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);

        $user->setFullname($fullName);
        $user->setSurname($surname);
        $user->setAge($age);
        $user->setPassword($hashedPassword);
        $user->setEmail($email);

        return $user;
    }
}

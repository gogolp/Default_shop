<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AuthService
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {}

    public function registerUser(string $name, string $password): array
    {
        if ($this->userRepository->findOneBy(['name' => $name])) {
            return [
                'success' => false,
                'message' => 'User with this name already exists',
            ];
        }

        $user = new User();
        $user->setName($name);

        $hashedPassword = $this->passwordHasher->hashPassword($user, $password);
        $user->setPassword($hashedPassword);

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return [
            'success' => true,
            'message' => 'User registered successfully',
            'user_id' => $user->getId()
        ];
    }
}

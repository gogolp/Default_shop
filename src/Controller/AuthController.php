<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\AuthService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

#[Route('/api', name: 'api_')]
class AuthController extends AbstractController
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    #[Route('/register', name: 'register', methods: ['POST'])]
    public function register(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $name = $data['name'] ?? null;
        $password = $data['password'] ?? null;

        if (!$name || !$password) {
            return $this->json(['status' => 'error', 'message' => 'Name and password are required'], 400);
        }

        $result = $this->authService->registerUser($name, $password);

        if (!$result['success']) {
            return $this->json(['status' => 'error', 'message' => $result['message']], 409);
        }

        return $this->json(['status' => 'success', 'message' => $result['message'], 'user_id' => $result['user_id']], 201);
    }

    #[Route('/login', name: 'login', methods: ['POST'])]
    public function login(#[CurrentUser] ?User $user): JsonResponse
    {
        if (null === $user) {
            return $this->json([
                'message' => 'Missing credentials',
            ], 401);
        }

        return $this->json([
            'status' => 'success',
            'message' => 'Login successful',
            'user' => [
                'id' => $user->getId(),
                'name' => $user->getUserIdentifier()
            ]
        ]);
    }

    #[Route('/logout', name: 'logout', methods: ['POST', 'GET'])]
    public function logout(): void
    {
        throw new \Exception('This should never be reached!');
    }
}

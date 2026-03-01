<?php

namespace App\Controller;

use App\Service\OrderService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\User;

#[Route('/api/orders', name: 'api_orders_')]
#[IsGranted('ROLE_USER')]
class OrderController extends AbstractController
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    #[Route('', name: 'place', methods: ['POST'])]
    public function placeOrder(#[CurrentUser] ?User $user): JsonResponse
    {
        if (null === $user) {
            return $this->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $result = $this->orderService->checkout($user);

        return $this->json($result, $result['code'] ?? 200);
    }

    #[Route('', name: 'history', methods: ['GET'])]
    public function history(#[CurrentUser] ?User $user): JsonResponse
    {
        if (null === $user) {
            return $this->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        $data = $this->orderService->getUserOrders($user);

        return $this->json(['status' => 'success', 'data' => $data]);
    }
}

<?php

namespace App\Controller;

use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/cart', name: 'api_cart_')]
#[IsGranted('ROLE_USER')]
class CartController extends AbstractController
{
    public function __construct(
        private readonly CartService $cartService
    ) {
    }

    #[Route('', name: 'view', methods: ['GET'])]
    public function view(): JsonResponse
    {
        $data = $this->cartService->getCartData();
        return $this->json(['status' => 'success', 'data' => $data]);
    }

    #[Route('/add', name: 'add', methods: ['POST'])]
    public function add(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $productId = $data['product_id'] ?? null;
        $quantity = $data['quantity'] ?? 1;

        if (!$productId) {
            return $this->json(['status' => 'error', 'message' => 'Product ID is required'], 400);
        }

        $result = $this->cartService->addProduct((int) $productId, (int) $quantity);

        if ($result['status'] === 'error') {
            return $this->json($result, 400);
        }

        return $this->json($result);
    }

    #[Route('/update', name: 'update', methods: ['PUT', 'POST'])]
    public function update(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $productId = $data['product_id'] ?? null;
        $quantity = $data['quantity'] ?? 0;

        if (!$productId) {
            return $this->json(['status' => 'error', 'message' => 'Product ID is required'], 400);
        }

        $result = $this->cartService->updateProduct((int) $productId, (int) $quantity);

        if ($result['status'] === 'error') {
            return $this->json($result, 400);
        }

        return $this->json($result);
    }

    #[Route('/remove/{productId}', name: 'remove', methods: ['DELETE'])]
    public function remove(int $productId): JsonResponse
    {
        $this->cartService->removeProduct($productId);
        return $this->json(['status' => 'success', 'message' => 'Product removed from cart']);
    }

    #[Route('/clear', name: 'clear', methods: ['DELETE'])]
    public function clear(): JsonResponse
    {
        $this->cartService->clearCart();
        return $this->json(['status' => 'success', 'message' => 'Cart cleared']);
    }
}

<?php

namespace App\Service;

use App\Repository\ProductRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    private const CART_SESSION_KEY = 'shop_cart';

    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly ProductRepository $productRepository
    ) {}

    public function getCartData(): array
    {
        $session = $this->requestStack->getSession();
        $cartIds = $session->get(self::CART_SESSION_KEY, []);

        if (empty($cartIds)) {
            return ['items' => [], 'total' => 0];
        }

        $items = [];
        $total = 0;

        foreach ($cartIds as $productId => $quantity) {
            $product = $this->productRepository->find($productId);
            if (!$product) {
                continue;
            }

            $price = (float) $product->getPrice();
            $subtotal = $price * $quantity;

            $items[] = [
                'product_id' => $product->getId(),
                'name' => $product->getName(),
                'price' => $price,
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ];
            $total += $subtotal;
        }

        return [
            'items' => $items,
            'total' => $total
        ];
    }

    public function getRawCart(): array
    {
        $session = $this->requestStack->getSession();
        return $session->get(self::CART_SESSION_KEY, []);
    }

    public function addProduct(int $productId, int $quantity = 1): array
    {
        if ($quantity <= 0) {
            return ['status' => 'error', 'message' => 'Quantity must be positive'];
        }

        $product = $this->productRepository->find($productId);
        if (!$product) {
            return ['status' => 'error', 'message' => 'Product not found'];
        }

        $session = $this->requestStack->getSession();
        $cart = $session->get(self::CART_SESSION_KEY, []);

        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }

        $session->set(self::CART_SESSION_KEY, $cart);

        return ['status' => 'success', 'message' => 'Product added to cart'];
    }

    /**
     * Видалити товар з кошика
     */
    public function removeProduct(int $productId): void
    {
        $session = $this->requestStack->getSession();
        $cart = $session->get(self::CART_SESSION_KEY, []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            $session->set(self::CART_SESSION_KEY, $cart);
        }
    }

    public function updateProduct(int $productId, int $quantity): array
    {
        if ($quantity <= 0) {
            $this->removeProduct($productId);
            return ['status' => 'success', 'message' => 'Product removed'];
        }

        $session = $this->requestStack->getSession();
        $cart = $session->get(self::CART_SESSION_KEY, []);

        if (isset($cart[$productId])) {
            $cart[$productId] = $quantity;
            $session->set(self::CART_SESSION_KEY, $cart);
            return ['status' => 'success', 'message' => 'Quantity updated'];
        }

        return ['status' => 'error', 'message' => 'Product is not in the cart'];
    }

    public function clearCart(): void
    {
        $session = $this->requestStack->getSession();
        $session->remove(self::CART_SESSION_KEY);
    }
}

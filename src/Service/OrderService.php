<?php

namespace App\Service;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\User;
use App\Repository\ProductRepository;
use App\Repository\OrderRepository;
use Doctrine\ORM\EntityManagerInterface;

class OrderService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ProductRepository $productRepository,
        private readonly OrderRepository $orderRepository,
        private readonly CartService $cartService
    ) {}

    public function checkout(User $user): array
    {
        $cartData = $this->cartService->getRawCart();

        if (empty($cartData)) {
            return ['status' => 'error', 'message' => 'Your cart is empty', 'code' => 400];
        }

        $this->entityManager->beginTransaction();

        try {
            $order = new Order();
            $order->setUser($user);
            $order->setCreatedAt(new \DateTimeImmutable());

            $this->entityManager->persist($order);

            foreach ($cartData as $productId => $quantity) {
                $product = $this->productRepository->find($productId);

                if (!$product) {
                    continue;
                }

                $orderItem = new OrderItem();
                $orderItem->setOrder($order);
                $orderItem->setProduct($product);
                $orderItem->setQuantity($quantity);
                $orderItem->setPrice($product->getPrice());

                $this->entityManager->persist($orderItem);
            }

            $this->entityManager->flush();
            $this->entityManager->commit();

            $this->cartService->clearCart();

            return ['status' => 'success', 'message' => 'Order placed successfully', 'order_id' => $order->getId(), 'code' => 201];

        } catch (\Exception $e) {
            $this->entityManager->rollback();
            return ['status' => 'error', 'message' => 'Error placing order: ' . $e->getMessage(), 'code' => 500];
        }
    }

    public function getUserOrders(User $user): array
    {
        $orders = $this->orderRepository->findBy(['user' => $user], ['createdAt' => 'DESC']);
        $result = [];

        foreach ($orders as $order) {
            $items = [];
            $total = 0;

            foreach ($order->getOrderItems() as $item) {
                $subtotal = $item->getPrice() * $item->getQuantity();
                $total += $subtotal;

                $items[] = [
                    'product_name' => $item->getProduct() ? $item->getProduct()->getName() : 'Unknown Product',
                    'price' => (float) $item->getPrice(),
                    'quantity' => $item->getQuantity(),
                    'subtotal' => (float) $subtotal
                ];
            }

            $result[] = [
                'order_id' => $order->getId(),
                'created_at' => $order->getCreatedAt()->format('Y-m-d H:i:s'),
                'total_amount' => (float) $total,
                'items' => $items
            ];
        }

        return $result;
    }
}

<?php

namespace App\Service;

use App\Repository\ProductRepository;
use App\Repository\CategoryRepository;

class ProductService
{
    public function __construct(
        private readonly ProductRepository $productRepository,
        private readonly CategoryRepository $categoryRepository
    ) {}

    public function getProducts(?int $categoryId = null): array
    {
        $products = [];

        if ($categoryId) {
            $category = $this->categoryRepository->find($categoryId);
            if (!$category) {
                return [];
            }
            $products = $this->productRepository->findBy(['category' => $category]);
        } else {
            $products = $this->productRepository->findAll();
        }

        return array_map(fn($product) => [
            'id' => $product->getId(),
            'name' => $product->getName(),
            'price' => (float) $product->getPrice(),
            'category' => [
                'id' => $product->getCategory()->getId(),
                'name' => $product->getCategory()->getName()
            ]
        ], $products);
    }

    public function getProductDetails(int $id): ?array
    {
        $product = $this->productRepository->find($id);

        if (!$product) {
            return null;
        }

        return [
            'id' => $product->getId(),
            'name' => $product->getName(),
            'price' => (float) $product->getPrice(),
            'category' => [
                'id' => $product->getCategory()->getId(),
                'name' => $product->getCategory()->getName()
            ]
        ];
    }
}

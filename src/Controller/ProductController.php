<?php

namespace App\Controller;

use App\Service\ProductService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api', name: 'api_')]
class ProductController extends AbstractController
{
    public function __construct(
        private readonly ProductService $productService
    ) {}

    #[Route('/products', name: 'products_list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $categoryId = $request->query->getInt('category_id');
        $categoryId = $categoryId > 0 ? $categoryId : null;

        $data = $this->productService->getProducts($categoryId);

        return $this->json([
            'status' => 'success',
            'data' => $data
        ]);
    }

    #[Route('/products/{id}', name: 'products_detail', methods: ['GET'])]
    public function detail(int $id): JsonResponse
    {
        $data = $this->productService->getProductDetails($id);

        if (!$data) {
            return $this->json([
                'status' => 'error',
                'message' => 'Product not found'
            ], 404);
        }

        return $this->json([
            'status' => 'success',
            'data' => $data
        ]);
    }
}

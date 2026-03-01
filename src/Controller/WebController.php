<?php

namespace App\Controller;

use App\Service\ProductService;
use App\Service\CategoryService;
use App\Repository\CategoryRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class WebController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(Request $request, ProductService $productService, CategoryRepository $categoryRepository): Response
    {
        $categoryId = $request->query->get('category_id');

        $products = $productService->getProducts($categoryId ? (int) $categoryId : null);
        $categories = $categoryRepository->findAll();

        return $this->render('home.html.twig', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

    #[Route('/login-page', name: 'app_login_page')]
    public function loginPage(): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }
        return $this->render('login.html.twig');
    }

    #[Route('/register-page', name: 'app_register_page')]
    public function registerPage(): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home');
        }
        return $this->render('register.html.twig');
    }

    #[Route('/cart', name: 'app_cart_page')]
    public function cartPage(): Response
    {
        return $this->render('cart.html.twig');
    }

    #[Route('/orders', name: 'app_orders_page')]
    public function ordersPage(): Response
    {
        return $this->render('orders.html.twig');
    }
}

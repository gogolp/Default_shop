<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $user = new User();
        $user->setName('testuser');
        $user->setPassword($this->passwordHasher->hashPassword($user, 'password123'));
        $manager->persist($user);

        $categoriesData = ['Електроніка', 'Одяг', 'Книги', 'Дім та Сад'];
        $categories = [];

        foreach ($categoriesData as $name) {
            $category = new Category();
            $category->setName($name);
            $manager->persist($category);
            $categories[] = $category;
        }

        $productsData = [
            ['Кабель Type-C', 299.00, $categories[0]],
            ['Ноутбук XYZ', 24500.50, $categories[0]],
            ['Навушники Бездротові', 1500.00, $categories[0]],

            ['Футболка Біла', 450.00, $categories[1]],
            ['Джинси Чоловічі', 1200.00, $categories[1]],

            ['Книга "Чистий Код"', 600.00, $categories[2]],
            ['PHP для чайників', 350.00, $categories[2]],

            ['Набір посуду', 1899.99, $categories[3]],
        ];

        foreach ($productsData as [$name, $price, $category]) {
            $product = new Product();
            $product->setName($name);
            $product->setPrice((string) $price);
            $product->setCategory($category);
            $manager->persist($product);
        }

        $manager->flush();
    }
}

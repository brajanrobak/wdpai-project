<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\Product;
use App\Repository\ProductRepository;
use DateTimeImmutable;

final class PantryController extends AppController
{
    private ProductRepository $products;

    public function __construct(?ProductRepository $productRepository = null)
    {
        $this->products = $productRepository ?? new ProductRepository((new Database())->connect());
    }

    public function index(): void
    {
        $this->requireLogin();

        $products = $this->products->findActive();

        $this->render('pantry', [
            'pageTitle' => 'FoodSaver - Pantry',
            'products' => $products,
            'expiringSoon' => count(array_filter(
                $products,
                static fn (Product $p): bool => $p->getDaysLeft() <= 2,
            )),
        ]);
    }

    public function show(int $id): void
    {
        $this->requireLogin();

        $product = $this->products->find($id);

        if ($product === null) {
            http_response_code(404);
            (new DefaultController())->notFound();
            return;
        }

        $this->render('product', [
            'pageTitle' => 'FoodSaver - ' . $product->getName(),
            'product' => $product,
        ]);
    }

    public function create(): void
    {
        $this->requireLogin();

        $categories = ['Fruit', 'Dairy', 'Vegetables', 'Meat', 'Bakery', 'Other'];
        $locations = ['Fridge', 'Freezer', 'Pantry'];

        if (!$this->isPost()) {
            $this->render('add-product', [
                'pageTitle' => 'FoodSaver - Add product',
                'categories' => $categories,
                'locations' => $locations,
            ]);
            return;
        }

        $token = (string) ($_POST['csrfToken'] ?? '');
        $name = trim((string) ($_POST['name'] ?? ''));
        $expiration = trim((string) ($_POST['expiration'] ?? ''));
        $category = (string) ($_POST['category'] ?? '');
        $location = (string) ($_POST['location'] ?? '');
        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT);

        $errors = [];

        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $errors[] = 'Form expired. Please refresh the page and try again.';
        }

        if ($name === '' || mb_strlen($name) > 120) {
            $errors[] = 'Product name is required (max 120 characters).';
        }

        $expirationDate = DateTimeImmutable::createFromFormat('!Y-m-d', $expiration);
        if (
            $expiration === ''
            || $expirationDate === false
            || $expirationDate->format('Y-m-d') !== $expiration
        ) {
            $errors[] = 'Please provide a valid expiration date.';
        }

        if (!in_array($category, $categories, true)) {
            $errors[] = 'Please select a valid category.';
        }

        if (!in_array($location, $locations, true)) {
            $errors[] = 'Please select a valid storage location.';
        }

        if ($quantity === false || $quantity < 1) {
            $errors[] = 'Quantity must be a whole number greater than or equal to 1.';
        }

        if ($errors !== []) {
            if (http_response_code() !== 403) {
                http_response_code(422);
            }
            $this->render('add-product', [
                'pageTitle' => 'FoodSaver - Add product',
                'categories' => $categories,
                'locations' => $locations,
                'errors' => $errors,
                'form' => [
                    'name' => $name,
                    'expiration' => $expiration,
                    'category' => $category,
                    'location' => $location,
                    'quantity' => (string) ($_POST['quantity'] ?? '1'),
                ],
            ]);
            return;
        }

        $product = new Product(
            null,
            $name,
            $category,
            $location,
            (int) $quantity,
            $expirationDate,
            'active',
        );

        $this->products->save($product);
        $this->redirect('/pantry');
    }

    public function consume(int $id): void
    {
        $this->requireLogin();

        if (!$this->isPost()) {
            $this->redirect('/pantry/' . $id);
        }

        if (!$this->isCsrfTokenValid((string) ($_POST['csrfToken'] ?? ''))) {
            http_response_code(403);
            exit('Invalid CSRF token');
        }

        if ($this->products->find($id) === null) {
            http_response_code(404);
            (new DefaultController())->notFound();
            return;
        }

        $this->products->updateStatus($id, 'consumed');
        $this->redirect('/pantry');
    }

    public function discard(int $id): void
    {
        $this->requireLogin();

        if (!$this->isPost()) {
            $this->redirect('/pantry/' . $id);
        }

        if (!$this->isCsrfTokenValid((string) ($_POST['csrfToken'] ?? ''))) {
            http_response_code(403);
            exit('Invalid CSRF token');
        }

        if ($this->products->find($id) === null) {
            http_response_code(404);
            (new DefaultController())->notFound();
            return;
        }

        $this->products->updateStatus($id, 'discarded');
        $this->redirect('/pantry');
    }

    public function delete(int $id): void
    {
        $this->requireLogin();

        if (!$this->isPost()) {
            $this->redirect('/pantry/' . $id);
        }

        if (!$this->isCsrfTokenValid((string) ($_POST['csrfToken'] ?? ''))) {
            http_response_code(403);
            exit('Invalid CSRF token');
        }

        if ($this->products->find($id) === null) {
            http_response_code(404);
            (new DefaultController())->notFound();
            return;
        }

        $this->products->delete($id);
        $this->redirect('/pantry');
    }

    public function history(): void
    {
        $this->requireLogin();

        $this->render('history', [
            'pageTitle' => 'FoodSaver - History',
            'history' => $this->products->findHistory(),
        ]);
    }
}

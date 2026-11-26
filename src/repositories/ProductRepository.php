<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;
use DateTimeImmutable;
use PDO;

final class ProductRepository
{
    public function __construct(private PDO $database)
    {
    }

    /** @return list<Product> */
    public function findAll(): array
    {
        $statement = $this->database->query(
            'SELECT id, name, category, location, quantity, expiration_date, status, created_at, updated_at
             FROM products
             ORDER BY expiration_date ASC, id ASC'
        );

        $products = [];
        foreach ($statement->fetchAll() as $row) {
            $products[] = $this->mapRowToProduct($row);
        }

        return $products;
    }

    /** @return list<Product> */
    public function findActive(): array
    {
        $statement = $this->database->prepare(
            'SELECT id, name, category, location, quantity, expiration_date, status, created_at, updated_at
             FROM products
             WHERE status = :status
             ORDER BY expiration_date ASC, id ASC'
        );
        $statement->execute(['status' => 'active']);

        $products = [];
        foreach ($statement->fetchAll() as $row) {
            $products[] = $this->mapRowToProduct($row);
        }

        return $products;
    }

    /** @return list<Product> */
    public function findHistory(): array
    {
        $statement = $this->database->query(
            "SELECT id, name, category, location, quantity, expiration_date, status, created_at, updated_at
             FROM products
             WHERE status IN ('consumed', 'discarded')
             ORDER BY updated_at DESC, id DESC"
        );

        $products = [];
        foreach ($statement->fetchAll() as $row) {
            $products[] = $this->mapRowToProduct($row);
        }

        return $products;
    }

    public function find(int $id): ?Product
    {
        $statement = $this->database->prepare(
            'SELECT id, name, category, location, quantity, expiration_date, status, created_at, updated_at
             FROM products
             WHERE id = :id'
        );
        $statement->execute(['id' => $id]);

        $row = $statement->fetch();

        return $row === false ? null : $this->mapRowToProduct($row);
    }

    public function save(Product $product): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO products (name, category, location, quantity, expiration_date, status)
             VALUES (:name, :category, :location, :quantity, :expiration_date, :status)
             RETURNING id'
        );
        $statement->execute([
            'name' => $product->getName(),
            'category' => $product->getCategory(),
            'location' => $product->getLocation(),
            'quantity' => $product->getQuantity(),
            'expiration_date' => $product->getExpirationDate()->format('Y-m-d'),
            'status' => $product->getStatus(),
        ]);

        $product->setId((int) $statement->fetchColumn());
    }

    public function update(Product $product): void
    {
        if ($product->getId() === null) {
            throw new \InvalidArgumentException('Cannot update a product without an id.');
        }

        $statement = $this->database->prepare(
            'UPDATE products
             SET name = :name,
                 category = :category,
                 location = :location,
                 quantity = :quantity,
                 expiration_date = :expiration_date,
                 status = :status,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $product->getId(),
            'name' => $product->getName(),
            'category' => $product->getCategory(),
            'location' => $product->getLocation(),
            'quantity' => $product->getQuantity(),
            'expiration_date' => $product->getExpirationDate()->format('Y-m-d'),
            'status' => $product->getStatus(),
        ]);
    }

    public function updateStatus(int $id, string $status): void
    {
        $statement = $this->database->prepare(
            'UPDATE products
             SET status = :status,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $id,
            'status' => $status,
        ]);
    }

    public function delete(int $id): void
    {
        $statement = $this->database->prepare(
            'DELETE FROM products WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    /** @param array<string, mixed> $row */
    private function mapRowToProduct(array $row): Product
    {
        return new Product(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['category'],
            (string) $row['location'],
            (int) $row['quantity'],
            new DateTimeImmutable((string) $row['expiration_date']),
            (string) $row['status'],
            new DateTimeImmutable((string) $row['created_at']),
            new DateTimeImmutable((string) $row['updated_at']),
        );
    }
}

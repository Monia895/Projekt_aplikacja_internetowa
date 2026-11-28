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
            'SELECT id, name, description, status, created_at, updated_at
             FROM products
             ORDER BY created_at DESC'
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
            'SELECT id, name, description, status, created_at, updated_at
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
            'INSERT INTO products (name, description, status)
             VALUES (:name, :description, :status)
             RETURNING id'
        );
        $statement->execute([
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'status' => $product->getStatus(),
        ]);

        $product->setId((int) $statement->fetchColumn());
    }

    public function update(Product $product): void
    {
        if ($product->getId() === null) {
            throw new \InvalidArgumentException('Nie można zaktualizować produktu bez id.');
        }

        $statement = $this->database->prepare(
            'UPDATE products
             SET name = :name,
                 description = :description,
                 status = :status,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $product->getId(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'status' => $product->getStatus(),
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
            $row['description'] === null ? null : (string) $row['description'],
            (string) $row['status'],
            new DateTimeImmutable((string) $row['created_at']),
            new DateTimeImmutable((string) $row['updated_at']),
        );
    }
}
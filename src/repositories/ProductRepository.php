<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Product;
use DateTimeImmutable;
use PDO;

final class ProductRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * @return Product[]
     */
    public function findAllByUserId(int $userId, string $search = '', string $sort = 'newest'): array
    {
        $sql = '
            SELECT id, user_id, name, description, status, created_at
            FROM products
            WHERE user_id = :user_id
        ';
        $params = ['user_id' => $userId];

        if ($search !== '') {
            $sql .= " AND (name ILIKE :search OR COALESCE(description, '') ILIKE :search)";
            $params['search'] = '%' . $search . '%';
        }

        $orderBy = match ($sort) {
            'oldest' => 'created_at ASC',
            'name_asc' => 'name ASC',
            'status' => "CASE status WHEN 'expiring' THEN 1 WHEN 'active' THEN 2 WHEN 'fresh' THEN 3 ELSE 4 END ASC, created_at DESC",
            default => 'created_at DESC',
        };

        $sql .= ' ORDER BY ' . $orderBy;

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = new Product(
                (int) $row['id'],
                (string) $row['name'],
                $row['description'] !== null ? (string) $row['description'] : null,
                (string) $row['status'],
                new DateTimeImmutable((string) $row['created_at']),
                $row['user_id'] !== null ? (int) $row['user_id'] : null,
            );
        }

        return $products;
    }

    public function save(Product $product): void
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO products (user_id, name, description, status)
            VALUES (:user_id, :name, :description, :status)
        ');
        $stmt->execute([
            'user_id' => $product->getUserId(),
            'name' => $product->getName(),
            'description' => $product->getDescription(),
            'status' => $product->getStatus(),
        ]);
    }

    public function updateStatus(int $productId, int $userId, string $status): void
    {
        $stmt = $this->pdo->prepare('
            UPDATE products
            SET status = :status
            WHERE id = :id AND user_id = :user_id
        ');
        $stmt->execute([
            'status' => $status,
            'id' => $productId,
            'user_id' => $userId,
        ]);
    }

    public function delete(int $productId, int $userId): void
    {
        $stmt = $this->pdo->prepare('
            DELETE FROM products
            WHERE id = :id AND user_id = :user_id
        ');
        $stmt->execute([
            'id' => $productId,
            'user_id' => $userId,
        ]);
    }
}
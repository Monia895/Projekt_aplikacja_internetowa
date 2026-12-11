<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\RoutineItem;
use PDO;

final class RoutineRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * @return RoutineItem[]
     */
    public function findAllByUserId(int $userId): array
    {
        $stmt = $this->pdo->prepare('
            SELECT
                ri.id,
                ri.user_id,
                ri.product_id,
                ri.time_of_day,
                ri.step_order,
                ri.notes,
                p.name AS product_name,
                p.status AS product_status
            FROM routine_items ri
            INNER JOIN products p ON p.id = ri.product_id
            WHERE ri.user_id = :user_id AND p.user_id = :user_id
            ORDER BY ri.step_order ASC, ri.id ASC
        ');
        $stmt->execute(['user_id' => $userId]);

        $items = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $items[] = new RoutineItem(
                (int) $row['id'],
                (int) $row['user_id'],
                (int) $row['product_id'],
                (string) $row['time_of_day'],
                (int) $row['step_order'],
                $row['notes'] !== null ? (string) $row['notes'] : null,
                (string) $row['product_name'],
                (string) $row['product_status'],
            );
        }

        return $items;
    }

    public function add(int $userId, int $productId, string $timeOfDay, int $stepOrder, ?string $notes): bool
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO routine_items (user_id, product_id, time_of_day, step_order, notes)
            SELECT :user_id, id, :time_of_day, :step_order, :notes
            FROM products
            WHERE id = :product_id AND user_id = :user_id
        ');
        $stmt->execute([
            'user_id' => $userId,
            'product_id' => $productId,
            'time_of_day' => $timeOfDay,
            'step_order' => $stepOrder,
            'notes' => $notes,
        ]);

        return $stmt->rowCount() > 0;
    }

    public function delete(int $itemId, int $userId): void
    {
        $stmt = $this->pdo->prepare('
            DELETE FROM routine_items
            WHERE id = :id AND user_id = :user_id
        ');
        $stmt->execute([
            'id' => $itemId,
            'user_id' => $userId,
        ]);
    }
}
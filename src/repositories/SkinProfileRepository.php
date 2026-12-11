<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\SkinProfile;
use DateTimeImmutable;
use PDO;

final class SkinProfileRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByUserId(int $userId): ?SkinProfile
    {
        $stmt = $this->pdo->prepare('
            SELECT id, user_id, skin_type, sensitivity_level, goals, updated_at
            FROM skin_profiles
            WHERE user_id = :user_id
            LIMIT 1
        ');
        $stmt->execute(['user_id' => $userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $rawGoals = trim((string) ($row['goals'] ?? ''));
        $goals = $rawGoals === '' ? [] : explode(',', $rawGoals);

        return new SkinProfile(
            (int) $row['id'],
            (int) $row['user_id'],
            (string) $row['skin_type'],
            (string) $row['sensitivity_level'],
            $goals,
            new DateTimeImmutable((string) $row['updated_at']),
        );
    }

    public function save(SkinProfile $profile): void
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO skin_profiles (user_id, skin_type, sensitivity_level, goals, updated_at)
            VALUES (:user_id, :skin_type, :sensitivity_level, :goals, CURRENT_TIMESTAMP)
            ON CONFLICT (user_id) DO UPDATE SET
                skin_type = EXCLUDED.skin_type,
                sensitivity_level = EXCLUDED.sensitivity_level,
                goals = EXCLUDED.goals,
                updated_at = CURRENT_TIMESTAMP
        ');
        $stmt->execute([
            'user_id' => $profile->getUserId(),
            'skin_type' => $profile->getSkinType(),
            'sensitivity_level' => $profile->getSensitivityLevel(),
            'goals' => implode(',', $profile->getGoals()),
        ]);
    }
}
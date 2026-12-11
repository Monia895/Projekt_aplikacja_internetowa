<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\User;
use DateTimeImmutable;
use PDO;

final class UserRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->pdo->prepare('
            SELECT id, email, password_hash, name, created_at
            FROM users
            WHERE LOWER(email) = LOWER(:email)
            LIMIT 1
        ');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new User(
            (int) $row['id'],
            (string) $row['email'],
            (string) $row['password_hash'],
            (string) $row['name'],
            new DateTimeImmutable((string) $row['created_at']),
        );
    }

    public function save(User $user): void
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO users (email, password_hash, name)
            VALUES (:email, :password_hash, :name)
        ');
        $stmt->execute([
            'email' => $user->getEmail(),
            'password_hash' => $user->getPassword(),
            'name' => $user->getName(),
        ]);
    }
}
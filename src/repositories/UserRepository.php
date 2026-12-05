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
            SELECT id, email, password, name, created_at
            FROM users
            WHERE email = :email
        ');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return new User(
            (int) $row['id'],
            (string) $row['email'],
            (string) $row['password'],
            (string) $row['name'],
            new DateTimeImmutable((string) $row['created_at']),
        );
    }

    public function save(User $user): void
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO users (email, password, name)
            VALUES (:email, :password, :name)
        ');
        $stmt->execute([
            'email' => $user->getEmail(),
            'password' => $user->getPassword(),
            'name' => $user->getName(),
        ]);
    }
}
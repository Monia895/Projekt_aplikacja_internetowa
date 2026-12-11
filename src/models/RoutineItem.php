<?php

declare(strict_types=1);

namespace App\Model;

final class RoutineItem
{
    public const TIMES_OF_DAY = [
        'morning' => 'Rutyna poranna (AM)',
        'evening' => 'Rutyna wieczorna (PM)',
    ];

    public const STEPS = [
        1 => 'Krok 1: Oczyszczanie',
        2 => 'Krok 2: Tonizacja / Esencja',
        3 => 'Krok 3: Serum / Składnik aktywny',
        4 => 'Krok 4: Nawilżanie / Krem',
        5 => 'Krok 5: Ochrona SPF (rano) / Regeneracja (noc)',
    ];

    public function __construct(
        private ?int $id,
        private int $userId,
        private int $productId,
        private string $timeOfDay,
        private int $stepOrder,
        private ?string $notes = null,
        private ?string $productName = null,
        private ?string $productStatus = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->userId;
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getTimeOfDay(): string
    {
        return $this->timeOfDay;
    }

    public function getStepOrder(): int
    {
        return $this->stepOrder;
    }

    public function getStepLabel(): string
    {
        return self::STEPS[$this->stepOrder] ?? ('Krok ' . $this->stepOrder);
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function getProductName(): string
    {
        return $this->productName ?? 'Nieznany produkt';
    }

    public function getProductStatus(): string
    {
        return $this->productStatus ?? 'active';
    }
}
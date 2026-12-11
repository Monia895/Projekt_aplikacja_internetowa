<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class SkinProfile
{
    public const SKIN_TYPES = [
        'dry' => 'Cera sucha',
        'oily' => 'Cera tłusta',
        'combination' => 'Cera mieszana',
        'normal' => 'Cera normalna',
        'sensitive' => 'Cera naczynkowa / reaktywna',
    ];

    public const SENSITIVITY_LEVELS = [
        'low' => 'Niska (dobrze toleruje składniki aktywne)',
        'medium' => 'Umiarkowana (wymaga ostrożności przy kwasach i retinoidach)',
        'high' => 'Wysoka (skłonna do podrażnień i zaczerwienień)',
    ];

    public const AVAILABLE_GOALS = [
        'hydration' => 'Głębokie nawilżenie i odbudowa bariery hydrolipidowej',
        'acne' => 'Redukcja niedoskonałości i regulacja sebum',
        'anti_aging' => 'Działanie przeciwzmarszczkowe i ujędrnienie',
        'pigmentation' => 'Wyrównanie kolorytu i redukcja przebarwień',
        'soothing' => 'Wyciszenie rumienia i łagodzenie podrażnień',
    ];

    /**
     * @param string[] $goals
     */
    public function __construct(
        private ?int $id,
        private int $userId,
        private string $skinType,
        private string $sensitivityLevel,
        private array $goals = [],
        private ?DateTimeImmutable $updatedAt = null,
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

    public function getSkinType(): string
    {
        return $this->skinType;
    }

    public function getSkinTypeLabel(): string
    {
        return self::SKIN_TYPES[$this->skinType] ?? $this->skinType;
    }

    public function getSensitivityLevel(): string
    {
        return $this->sensitivityLevel;
    }

    public function getSensitivityLabel(): string
    {
        return self::SENSITIVITY_LEVELS[$this->sensitivityLevel] ?? $this->sensitivityLevel;
    }

    /**
     * @return string[]
     */
    public function getGoals(): array
    {
        return $this->goals;
    }

    /**
     * @return string[]
     */
    public function getGoalLabels(): array
    {
        return array_map(
            static fn (string $goal): string => self::AVAILABLE_GOALS[$goal] ?? $goal,
            $this->goals,
        );
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
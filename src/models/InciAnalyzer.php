<?php

declare(strict_types=1);

namespace App\Model;

final class InciAnalyzer
{
    private const INGREDIENT_RULES = [
        'niacinamide' => [
            'keywords' => ['niacinamide'],
            'label' => 'Niacynamid (Witamina B3)',
            'group' => 'active',
            'summary' => 'Reguluje wydzielanie sebum, wspiera barierę hydrolipidową i wyrównuje koloryt.',
        ],
        'retinoids' => [
            'keywords' => ['retinol', 'retinal', 'retinyl palmitate', 'hydroxypinacolone retinoate', 'adapalene'],
            'label' => 'Retinoidy (Witamina A)',
            'group' => 'strong_active',
            'summary' => 'Silny składnik przeciwzmarszczkowy i przeciwtrądzikowy — wymaga ochrony SPF i ostrożności przy cerze wrażliwej.',
        ],
        'aha_bha' => [
            'keywords' => ['glycolic acid', 'salicylic acid', 'lactic acid', 'mandelic acid', 'tartaric acid'],
            'label' => 'Kwasy złuszczające AHA / BHA',
            'group' => 'strong_active',
            'summary' => 'Złuszczają martwy naskórek i odblokowują pory; przy wysokich stężeniach mogą podrażniać.',
        ],
        'azelaic_pha' => [
            'keywords' => ['azelaic acid', 'gluconolactone', 'lactobionic acid'],
            'label' => 'Kwas azelainowy / kwasy PHA',
            'group' => 'gentle_active',
            'summary' => 'Łagodnie wyciszają rumień, nawilżają i wyrównują strukturę skóry.',
        ],
        'vitamin_c' => [
            'keywords' => ['ascorbic acid', 'l-ascorbic acid', 'ethyl ascorbic acid', 'ascorbyl glucoside', 'tetrahexyldecyl ascorbate'],
            'label' => 'Witamina C (antyoksydant)',
            'group' => 'active',
            'summary' => 'Rozjaśnia przebarwienia i chroni przed stresem oksydacyjnym.',
        ],
        'barrier_hydrators' => [
            'keywords' => ['hyaluronic acid', 'sodium hyaluronate', 'panthenol', 'allantoin', 'ceramide', 'centella asiatica', 'madecassoside', 'squalane', 'beta-glucan', 'ectoin'],
            'label' => 'Składniki nawilżające i kojące',
            'group' => 'soothing',
            'summary' => 'Odbudowują barierę hydrolipidową, wiążą wodę w naskórku i łagodzą podrażnienia.',
        ],
        'drying_alcohol' => [
            'keywords' => ['alcohol denat', 'denatured alcohol', 'isopropyl alcohol'],
            'label' => 'Alkohol wysuszający (Alcohol Denat.)',
            'group' => 'irritant',
            'summary' => 'Może przesuszać naskórek i osłabiać barierę ochronną przy regularnym stosowaniu.',
        ],
        'fragrance' => [
            'keywords' => ['parfum', 'fragrance', 'linalool', 'limonene', 'citronellol', 'geraniol', 'eugenol', 'coumarin'],
            'label' => 'Substancje zapachowe i potencjalne alergeny',
            'group' => 'irritant',
            'summary' => 'Częsta przyczyna reakcji alergicznych i zaczerwienień u osób z cerą reaktywną.',
        ],
    ];

    /**
     * @param Product[] $shelfProducts
     * @param RoutineItem[] $routineItems
     * @return array{
     *     detected: array<string, array{label: string, group: string, summary: string, highConcentration: bool}>,
     *     profileStatus: string,
     *     profileBadge: string,
     *     profileMessages: string[],
     *     conflictStatus: string,
     *     conflictBadge: string,
     *     conflictMessages: string[],
     *     autoDescription: string
     * }
     */
    public function analyze(
        string $rawInci,
        ?SkinProfile $profile,
        array $shelfProducts,
        array $routineItems,
    ): array {
        $normalized = mb_strtolower($rawInci);
        $tokens = array_values(array_filter(
            array_map('trim', preg_split('/[,;]+/', $normalized) ?: []),
        ));

        $detected = [];
        foreach (self::INGREDIENT_RULES as $key => $rule) {
            foreach ($tokens as $index => $token) {
                foreach ($rule['keywords'] as $keyword) {
                    if (str_contains($token, $keyword)) {
                        $detected[$key] = [
                            'label' => $rule['label'],
                            'group' => $rule['group'],
                            'summary' => $rule['summary'],
                            'highConcentration' => $index < 5,
                        ];
                        break 2;
                    }
                }
            }
        }

        [$profileStatus, $profileBadge, $profileMessages] = $this->evaluateProfile($detected, $profile);
        [$conflictStatus, $conflictBadge, $conflictMessages] = $this->evaluateConflicts($detected, $shelfProducts, $routineItems);

        $labels = array_map(static fn (array $item): string => $item['label'], $detected);
        $autoDescription = $labels !== []
            ? 'Kluczowe składniki INCI: ' . implode(', ', array_slice($labels, 0, 4)) . '.'
            : 'Kosmetyk dodany z analizatora składu INCI.';

        return [
            'detected' => $detected,
            'profileStatus' => $profileStatus,
            'profileBadge' => $profileBadge,
            'profileMessages' => $profileMessages,
            'conflictStatus' => $conflictStatus,
            'conflictBadge' => $conflictBadge,
            'conflictMessages' => $conflictMessages,
            'autoDescription' => $autoDescription,
        ];
    }

    /**
     * @param array<string, array{label: string, group: string, summary: string, highConcentration: bool}> $detected
     * @return array{0: string, 1: string, 2: string[]}
     */
    private function evaluateProfile(array $detected, ?SkinProfile $profile): array
    {
        if ($profile === null) {
            return [
                'neutral',
                'Brak ankiety cery',
                ['Wypełnij Ankietę i profil skóry (/quiz), aby dopasować analizę składników do wrażliwości i celów Twojej cery.'],
            ];
        }

        $warnings = [];
        $positives = [];
        $skinType = $profile->getSkinType();
        $sensitivity = $profile->getSensitivityLevel();
        $goals = $profile->getGoals();

        if ($sensitivity === 'high' || $skinType === 'sensitive') {
            if (isset($detected['drying_alcohol'])) {
                $warnings[] = 'Zawiera alkohol wysuszający, który przy Twojej wysokiej wrażliwości może wywołać pieczenie i rumień.';
            }
            if (isset($detected['fragrance'])) {
                $warnings[] = 'Obecne substancje zapachowe — przy cerze wrażliwej/naczynkowej zalecana jest próba uczuleniowa.';
            }
            if (isset($detected['niacinamide']) && $detected['niacinamide']['highConcentration']) {
                $warnings[] = 'Niacynamid znajduje się w pierwszej piątce składu (wysokie stężenie) — u cer reaktywnych może powodować chwilowe zaczerwienienie.';
            }
            if (isset($detected['aha_bha']) || isset($detected['retinoids'])) {
                $warnings[] = 'Formuła zawiera silny składnik aktywny (kwasy AHA/BHA lub retinoid) — wprowadzaj go stopniowo, maksymalnie 1–2 razy w tygodniu.';
            }
        }

        if ($skinType === 'dry' && isset($detected['drying_alcohol'])) {
            $warnings[] = 'Alkohol denaturowany może nasilać przesuszenie i uczucie ściągnięcia cery suchej.';
        }

        if (isset($detected['barrier_hydrators'])) {
            $positives[] = 'Zawiera składniki wspierające barierę hydrolipidową i nawilżenie.';
        }

        if (($skinType === 'oily' || $skinType === 'combination' || in_array('acne', $goals, true))
            && (isset($detected['niacinamide']) || isset($detected['aha_bha']) || isset($detected['azelaic_pha']))
        ) {
            $positives[] = 'Składniki aktywne w formule wspierają regulację sebum i Twój cel redukcji niedoskonałości.';
        }

        if (in_array('pigmentation', $goals, true)
            && (isset($detected['vitamin_c']) || isset($detected['niacinamide']) || isset($detected['azelaic_pha']))
        ) {
            $positives[] = 'Obecność antyoksydantów / niacynamidu pomaga wyrównać koloryt i rozjaśnić przebarwienia.';
        }

        if ($warnings !== []) {
            return ['warning', 'Wymaga ostrożności', array_merge($warnings, $positives)];
        }

        if ($positives === []) {
            $positives[] = 'Brak składników wysokiego ryzyka dla profilu: ' . $profile->getSkinTypeLabel() . '.';
        }

        return ['success', 'Zgodny z profilem', $positives];
    }

    /**
     * @param array<string, array{label: string, group: string, summary: string, highConcentration: bool}> $detected
     * @param Product[] $shelfProducts
     * @param RoutineItem[] $routineItems
     * @return array{0: string, 1: string, 2: string[]}
     */
    private function evaluateConflicts(array $detected, array $shelfProducts, array $routineItems): array
    {
        $conflicts = [];

        $shelfRetinoids = $this->findMatchingProducts($shelfProducts, ['retinol', 'retinal', 'retinoid']);
        $shelfAcids = $this->findMatchingProducts($shelfProducts, ['kwas', 'acid', 'aha', 'bha', 'glikolow', 'salicylow', 'migdałow']);
        $shelfVitC = $this->findMatchingProducts($shelfProducts, ['witamina c', 'vitamin c', 'ascorbic']);

        if (isset($detected['retinoids']) && $shelfAcids !== []) {
            $conflicts[] = 'Na Twojej półce masz produkty kwasowe (' . implode(', ', $shelfAcids) . '). Nie nakładaj ich w tym samym wieczornym kroku z retinoidami — stosuj je w różne dni.';
        }

        if (isset($detected['aha_bha']) && $shelfRetinoids !== []) {
            $conflicts[] = 'Na Twojej półce znajduje się produkt z retinoidem (' . implode(', ', $shelfRetinoids) . '). Rozdziel kwasy AHA/BHA i retinoidy na osobne wieczory.';
        }

        if (isset($detected['vitamin_c']) && ($shelfAcids !== [] || $shelfRetinoids !== [])) {
            $related = array_unique(array_merge($shelfAcids, $shelfRetinoids));
            $conflicts[] = 'Witaminę C najlepiej stosować rano pod krem z filtrem, oddzielnie od silnych kwasów lub retinoidów z Twojej półki (' . implode(', ', $related) . ').';
        }

        if (isset($detected['retinoids']) || isset($detected['aha_bha'])) {
            $hasMorningSpf = false;
            foreach ($routineItems as $item) {
                if ($item->getTimeOfDay() === 'morning' && stripos($item->getProductName(), 'spf') !== false) {
                    $hasMorningSpf = true;
                    break;
                }
            }

            if (!$hasMorningSpf) {
                $conflicts[] = 'Formuła zawiera składnik fotouwrażliwiający — upewnij się, że w rutynie porannej masz dodany krem z filtrem SPF 50.';
            }
        }

        if ($conflicts === []) {
            return [
                'success',
                'Brak konfliktów',
                ['Nie wykryto kolizji składników aktywnych z kosmetykami na Twojej Wirtualnej półce.'],
            ];
        }

        return ['warning', 'Konflikt z rutyną', $conflicts];
    }

    /**
     * @param Product[] $products
     * @param string[] $keywords
     * @return string[]
     */
    private function findMatchingProducts(array $products, array $keywords): array
    {
        $matched = [];
        foreach ($products as $product) {
            $haystack = mb_strtolower($product->getName() . ' ' . ($product->getDescription() ?? ''));
            foreach ($keywords as $keyword) {
                if (str_contains($haystack, $keyword)) {
                    $matched[] = $product->getName();
                    break;
                }
            }
        }

        return array_values(array_unique($matched));
    }
}
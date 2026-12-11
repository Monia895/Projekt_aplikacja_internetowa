<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\SkinProfile;
use App\Repository\ProductRepository;
use App\Repository\SkinProfileRepository;

final class DefaultController extends AppController
{
    private SkinProfileRepository $skinProfileRepository;
    private ProductRepository $productRepository;

    public function __construct(
        ?SkinProfileRepository $skinProfileRepository = null,
        ?ProductRepository $productRepository = null,
    ) {
        $pdo = (new Database())->connect();
        $this->skinProfileRepository = $skinProfileRepository ?? new SkinProfileRepository($pdo);
        $this->productRepository = $productRepository ?? new ProductRepository($pdo);
    }

    public function index(): void
    {
        $this->requireLogin();

        $userId = (int) $_SESSION['user_id'];
        $skinProfile = $this->skinProfileRepository->findByUserId($userId);
        $productsCount = count($this->productRepository->findAllByUserId($userId));
        $pageTitle = 'Panel główny — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/home.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function quiz(): void
    {
        $this->requireLogin();

        $userId = (int) $_SESSION['user_id'];
        $existingProfile = $this->skinProfileRepository->findByUserId($userId);

        $errors = [];
        $success = isset($_GET['saved']) ? 'Twój profil skóry został zapisany.' : null;

        $selectedSkinType = $existingProfile?->getSkinType() ?? '';
        $selectedSensitivity = $existingProfile?->getSensitivityLevel() ?? '';
        $selectedGoals = $existingProfile?->getGoals() ?? [];

        if ($this->isPost()) {
            $token = (string) ($_POST['csrfToken'] ?? '');
            $selectedSkinType = (string) ($_POST['skin_type'] ?? '');
            $selectedSensitivity = (string) ($_POST['sensitivity_level'] ?? '');
            $rawGoals = $_POST['goals'] ?? [];
            $selectedGoals = is_array($rawGoals)
                ? array_values(array_intersect(array_map('strval', $rawGoals), array_keys(SkinProfile::AVAILABLE_GOALS)))
                : [];

            if (!$this->isCsrfTokenValid($token)) {
                http_response_code(403);
                $errors[] = 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.';
            }
            if (!array_key_exists($selectedSkinType, SkinProfile::SKIN_TYPES)) {
                $errors[] = 'Wybierz swój typ cery.';
            }
            if (!array_key_exists($selectedSensitivity, SkinProfile::SENSITIVITY_LEVELS)) {
                $errors[] = 'Wybierz poziom wrażliwości skóry.';
            }

            if ($errors === []) {
                $profile = new SkinProfile(
                    $existingProfile?->getId(),
                    $userId,
                    $selectedSkinType,
                    $selectedSensitivity,
                    $selectedGoals,
                );
                $this->skinProfileRepository->save($profile);

                $this->redirect('/quiz?saved=1');
            }
        }

        $csrfToken = $this->csrfToken();
        $pageTitle = 'Ankieta i profil skóry — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/quiz.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function routine(): void
    {
        $this->requireLogin();

        $pageTitle = 'Rutyna pielęgnacyjna — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/routine.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function analyzer(): void
    {
        $this->requireLogin();

        $pageTitle = 'Analiza składu INCI — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/analyzer.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function notFound(): void
    {
        $pageTitle = '404 — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/not-found.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }
}
<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\RoutineItem;
use App\Repository\ProductRepository;
use App\Repository\RoutineRepository;

final class RoutineController extends AppController
{
    private RoutineRepository $routineRepository;
    private ProductRepository $productRepository;

    public function __construct(
        ?RoutineRepository $routineRepository = null,
        ?ProductRepository $productRepository = null,
    ) {
        $pdo = (new Database())->connect();
        $this->routineRepository = $routineRepository ?? new RoutineRepository($pdo);
        $this->productRepository = $productRepository ?? new ProductRepository($pdo);
    }

    public function index(): void
    {
        $this->requireLogin();

        $userId = (int) $_SESSION['user_id'];
        $products = $this->productRepository->findAllByUserId($userId, '', 'name_asc');
        $allItems = $this->routineRepository->findAllByUserId($userId);

        $morningItems = array_values(array_filter(
            $allItems,
            static fn (RoutineItem $item): bool => $item->getTimeOfDay() === 'morning',
        ));
        $eveningItems = array_values(array_filter(
            $allItems,
            static fn (RoutineItem $item): bool => $item->getTimeOfDay() === 'evening',
        ));

        $statusMessages = [
            'added' => 'Kosmetyk został dodany do planu pielęgnacji.',
            'deleted' => 'Pozycja została usunięta z rutyny.',
        ];
        $errorMessages = [
            'csrf' => 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.',
            'invalid' => 'Wybierz poprawny kosmetyk, porę dnia oraz krok pielęgnacji.',
        ];

        $success = $statusMessages[(string) ($_GET['status'] ?? '')] ?? null;
        $error = $errorMessages[(string) ($_GET['error'] ?? '')] ?? null;
        $csrfToken = $this->csrfToken();
        $pageTitle = 'Rutyna pielęgnacyjna — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/routine.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function add(): void
    {
        $this->requireLogin();

        if (!$this->isPost()) {
            $this->redirect('/routine');
        }

        $token = (string) ($_POST['csrfToken'] ?? '');
        if (!$this->isCsrfTokenValid($token)) {
            $this->redirect('/routine?error=csrf');
        }

        $userId = (int) $_SESSION['user_id'];
        $productId = (int) ($_POST['product_id'] ?? 0);
        $timeOfDay = (string) ($_POST['time_of_day'] ?? '');
        $stepOrder = (int) ($_POST['step_order'] ?? 0);
        $notes = trim((string) ($_POST['notes'] ?? ''));

        if (
            $productId <= 0
            || !array_key_exists($timeOfDay, RoutineItem::TIMES_OF_DAY)
            || !array_key_exists($stepOrder, RoutineItem::STEPS)
        ) {
            $this->redirect('/routine?error=invalid');
        }

        $saved = $this->routineRepository->add(
            $userId,
            $productId,
            $timeOfDay,
            $stepOrder,
            $notes === '' ? null : mb_substr($notes, 0, 255),
        );

        if (!$saved) {
            $this->redirect('/routine?error=invalid');
        }

        $this->redirect('/routine?status=added');
    }

    public function delete(): void
    {
        $this->requireLogin();

        if (!$this->isPost()) {
            $this->redirect('/routine');
        }

        $token = (string) ($_POST['csrfToken'] ?? '');
        if (!$this->isCsrfTokenValid($token)) {
            $this->redirect('/routine?error=csrf');
        }

        $itemId = (int) ($_POST['id'] ?? 0);
        $userId = (int) $_SESSION['user_id'];

        if ($itemId > 0) {
            $this->routineRepository->delete($itemId, $userId);
        }

        $this->redirect('/routine?status=deleted');
    }
}
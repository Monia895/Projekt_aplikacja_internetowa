<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\InciAnalyzer;
use App\Model\Product;
use App\Repository\ProductRepository;
use App\Repository\RoutineRepository;
use App\Repository\SkinProfileRepository;

final class AnalyzerController extends AppController
{
    private SkinProfileRepository $skinProfileRepository;
    private ProductRepository $productRepository;
    private RoutineRepository $routineRepository;
    private InciAnalyzer $analyzer;

    public function __construct(
        ?SkinProfileRepository $skinProfileRepository = null,
        ?ProductRepository $productRepository = null,
        ?RoutineRepository $routineRepository = null,
        ?InciAnalyzer $analyzer = null,
    ) {
        $pdo = (new Database())->connect();
        $this->skinProfileRepository = $skinProfileRepository ?? new SkinProfileRepository($pdo);
        $this->productRepository = $productRepository ?? new ProductRepository($pdo);
        $this->routineRepository = $routineRepository ?? new RoutineRepository($pdo);
        $this->analyzer = $analyzer ?? new InciAnalyzer();
    }

    public function index(): void
    {
        $this->requireLogin();

        $userId = (int) $_SESSION['user_id'];
        $skinProfile = $this->skinProfileRepository->findByUserId($userId);
        $shelfProducts = $this->productRepository->findAllByUserId($userId);
        $routineItems = $this->routineRepository->findAllByUserId($userId);

        $productName = '';
        $rawInci = '';
        $errors = [];
        $analysisResult = null;

        if ($this->isPost()) {
            $token = (string) ($_POST['csrfToken'] ?? '');
            $productName = trim((string) ($_POST['product_name'] ?? ''));
            $rawInci = trim((string) ($_POST['inci'] ?? ''));

            if (!$this->isCsrfTokenValid($token)) {
                http_response_code(403);
                $errors[] = 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.';
            }
            if ($rawInci === '') {
                $errors[] = 'Wklej listę składników INCI, aby przeprowadzić analizę.';
            }

            if ($errors === []) {
                $analysisResult = $this->analyzer->analyze(
                    $rawInci,
                    $skinProfile,
                    $shelfProducts,
                    $routineItems,
                );
            }
        }

        $csrfToken = $this->csrfToken();
        $pageTitle = 'Analiza składu INCI — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/analyzer.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function save(): void
    {
        $this->requireLogin();

        if (!$this->isPost()) {
            $this->redirect('/analyzer');
        }

        $token = (string) ($_POST['csrfToken'] ?? '');
        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            exit('Invalid CSRF token');
        }

        $userId = (int) $_SESSION['user_id'];
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));

        if ($name === '') {
            $name = 'Kosmetyk z analizatora INCI';
        }

        $product = new Product(
            null,
            mb_substr($name, 0, 160),
            $description === '' ? null : mb_substr($description, 0, 500),
            'fresh',
            null,
            $userId,
        );
        $this->productRepository->save($product);

        $this->redirect('/products');
    }
}
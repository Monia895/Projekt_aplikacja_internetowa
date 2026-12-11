<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\Product;
use App\Repository\ProductRepository;
use PDOException;

final class ProductController extends AppController
{
    private ProductRepository $productRepository;

    public function __construct(?ProductRepository $productRepository = null)
    {
        $this->productRepository = $productRepository
            ?? new ProductRepository((new Database())->connect());
    }

    public function index(): void
    {
        $this->requireLogin();

        $userId = (int) $_SESSION['user_id'];
        $search = trim((string) ($_GET['q'] ?? ''));
        $sort = (string) ($_GET['sort'] ?? 'newest');

        $products = $this->productRepository->findAllByUserId($userId, $search, $sort);
        $pageTitle = 'Wirtualna półka — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/products.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function create(): void
    {
        $this->requireLogin();

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim((string) ($_POST['name'] ?? ''));
            $description = trim((string) ($_POST['description'] ?? ''));
            $status = (string) ($_POST['status'] ?? 'active');
            $userId = (int) $_SESSION['user_id'];

            if ($name === '') {
                $error = 'Nazwa kosmetyku jest wymagana.';
            } else {
                try {
                    $product = new Product(
                        null,
                        $name,
                        $description === '' ? null : $description,
                        $status,
                        null,
                        $userId,
                    );
                    $this->productRepository->save($product);

                    header('Location: /products');
                    exit;
                } catch (PDOException) {
                    $error = 'Baza odrzuciła dane (np. niedozwolony status produktu).';
                }
            }
        }

        $pageTitle = 'Dodaj kosmetyk — SkinHarmony';

        ob_start();
        require dirname(__DIR__, 2) . '/public/views/product-create.html.php';
        $content = (string) ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    public function updateStatus(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = (int) ($_POST['id'] ?? 0);
            $status = (string) ($_POST['status'] ?? '');
            $userId = (int) $_SESSION['user_id'];
            $allowedStatuses = ['fresh', 'active', 'expiring'];

            if ($productId > 0 && in_array($status, $allowedStatuses, true)) {
                $this->productRepository->updateStatus($productId, $userId, $status);
            }
        }

        header('Location: /products');
        exit;
    }

    public function delete(): void
    {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productId = (int) ($_POST['id'] ?? 0);
            $userId = (int) $_SESSION['user_id'];

            if ($productId > 0) {
                $this->productRepository->delete($productId, $userId);
            }
        }

        header('Location: /products');
        exit;
    }
}
<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$sidebarCsrfToken = (string) ($csrfToken ?? $_SESSION['csrf_token'] ?? '');
?>
<nav class="sidebar" aria-label="Nawigacja główna">
    <a href="/" class="brand">SkinHarmony</a>
    <ul class="nav-list">
        <li><a href="/" class="nav-link" <?= $currentPath === '/' ? 'aria-current="page"' : '' ?>>Panel główny</a></li>
        <li><a href="/quiz" class="nav-link" <?= $currentPath === '/quiz' ? 'aria-current="page"' : '' ?>>Ankieta i profil skóry</a></li>
        <li><a href="/products" class="nav-link" <?= str_starts_with($currentPath, '/products') ? 'aria-current="page"' : '' ?>>Wirtualna półka</a></li>
        <li><a href="/routine" class="nav-link" <?= $currentPath === '/routine' ? 'aria-current="page"' : '' ?>>Rutyna pielęgnacyjna</a></li>
        <li><a href="/analyzer" class="nav-link" <?= $currentPath === '/analyzer' ? 'aria-current="page"' : '' ?>>Analiza składu INCI</a></li>

        <?php if (!empty($_SESSION['user_id'])): ?>
            <li class="nav-user">
                <span class="nav-user-label">
                    Zalogowano jako: <strong><?= htmlspecialchars((string) ($_SESSION['user_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                </span>
                <form method="POST" action="/logout" style="margin: 0;">
                    <input
                        type="hidden"
                        name="csrfToken"
                        value="<?= htmlspecialchars($sidebarCsrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <button
                        type="submit"
                        class="nav-link nav-logout"
                        style="background: none; border: none; font: inherit; cursor: pointer;"
                    >
                        Wyloguj się
                    </button>
                </form>
            </li>
        <?php else: ?>
            <li><a href="/login" class="nav-link" <?= $currentPath === '/login' ? 'aria-current="page"' : '' ?>>Logowanie</a></li>
            <li><a href="/register" class="nav-link" <?= $currentPath === '/register' ? 'aria-current="page"' : '' ?>>Rejestracja</a></li>
        <?php endif; ?>
    </ul>
</nav>
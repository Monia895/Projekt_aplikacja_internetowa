<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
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
            <li style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid rgba(0,0,0,0.08);">
                <span class="muted" style="display: block; font-size: 0.85rem; margin-bottom: 0.5rem;">
                    Zalogowano jako: <strong><?= htmlspecialchars((string) ($_SESSION['user_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                </span>
                <a href="/logout" class="nav-link">Wyloguj się</a>
            </li>
        <?php else: ?>
            <li><a href="/login" class="nav-link">Logowanie</a></li>
            <li><a href="/register" class="nav-link">Rejestracja</a></li>
        <?php endif; ?>
    </ul>
</nav>
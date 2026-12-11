<?php
$userName = (string) ($_SESSION['user_name'] ?? 'Użytkowniku');
$productsCount = $productsCount ?? 0;
?>
<div class="app-shell">
    <?php require __DIR__ . '/partials/sidebar.html.php'; ?>

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Panel główny • SkinHarmony</p>
                <h1>Witaj, <?= htmlspecialchars($userName, ENT_QUOTES, 'UTF-8') ?>!</h1>
                <p class="muted">Twoje centrum świadomej pielęgnacji i kontroli kosmetyków.</p>
            </div>
            <div>
                <a href="/products/create" class="btn">+ Dodaj kosmetyk</a>
            </div>
        </header>

        <section class="grid">
            <article class="card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                <div>
                    <p class="badge <?= $skinProfile !== null ? 'badge--success' : 'badge--warning' ?>">
                        <?= $skinProfile !== null ? 'Profil aktywny' : 'Wymaga uzupełnienia' ?>
                    </p>
                    <h2>Twój profil skóry</h2>

                    <?php if ($skinProfile === null): ?>
                        <p class="muted">Nie wypełniłaś jeszcze ankiety pielęgnacyjnej. Określ typ cery i cele, aby dopasować kosmetyki.</p>
                    <?php else: ?>
                        <p><strong>Typ cery:</strong> <?= htmlspecialchars($skinProfile->getSkinTypeLabel(), ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Wrażliwość:</strong> <?= htmlspecialchars($skinProfile->getSensitivityLabel(), ENT_QUOTES, 'UTF-8') ?></p>

                        <?php if ($skinProfile->getGoalLabels() !== []): ?>
                            <p style="margin-top: 0.75rem;"><strong>Cele pielęgnacyjne:</strong></p>
                            <ul style="margin: 0.35rem 0 0 1.25rem;">
                                <?php foreach ($skinProfile->getGoalLabels() as $goalLabel): ?>
                                    <li><?= htmlspecialchars($goalLabel, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div>
                    <a href="/quiz" class="btn btn--secondary">
                        <?= $skinProfile !== null ? 'Edytuj profil skóry' : 'Wypełnij ankietę' ?>
                    </a>
                </div>
            </article>

            <article class="card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                <div>
                    <p class="badge">Wirtualna półka</p>
                    <h2>Twoje kosmetyki: <?= (int) $productsCount ?></h2>
                    <p class="muted">Przeglądaj otwarte produkty, filtruj je według składników i pilnuj terminów przydatności.</p>
                </div>

                <div>
                    <a href="/products" class="btn btn--secondary">Przejdź do półki</a>
                </div>
            </article>
        </section>
    </main>
</div>
<div class="app-shell">
    <nav class="sidebar" aria-label="Nawigacja główna">
        <a href="/" class="brand">SkinHarmony</a>
        <ul class="nav-list">
            <li><a href="/" class="nav-link">Panel główny</a></li>
            <li><a href="/quiz" class="nav-link">Ankieta i profil skóry</a></li>
            <li><a href="/products" class="nav-link" aria-current="page">Wirtualna półka</a></li>
            <li><a href="/routine" class="nav-link">Rutyna pielęgnacyjna</a></li>
            <li><a href="/analyzer" class="nav-link">Analiza składu INCI</a></li>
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

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Zarządzanie kosmetykami</p>
                <h1>Moja wirtualna półka</h1>
                <p class="muted">Liczba kosmetyków na półce: <?= count($products) ?></p>
                <div style="margin-top: 1rem;">
                    <a href="/products/create" class="btn">+ Dodaj kosmetyk</a>
                </div>
            </div>
            <aside class="score-box" aria-label="Ostrzeżenie PAO">
                <div>
                    <p class="badge badge--warning">Alerty PAO</p>
                    <p class="muted">Sprawdzaj produkty ze statusem „expiring”, aby zużyć je na czas.</p>
                </div>
            </aside>
        </header>

        <section class="card" aria-label="Wyszukiwanie i filtrowanie">
            <form action="/products" method="get" class="filter-bar">
                <div class="field">
                    <label for="search-product">Szukaj wg nazwy, marki lub składnika INCI:</label>
                    <input type="search" id="search-product" name="q" class="input" placeholder="np. CeraVe, Witamina C...">
                </div>

                <div class="field">
                    <label for="sort-product">Sortuj:</label>
                    <select id="sort-product" name="sort" class="input">
                        <option value="pao_asc">Najkrótsze PAO (termin ważności)</option>
                        <option value="name_asc">Nazwa A-Z</option>
                    </select>
                </div>

                <button type="submit" class="btn">Filtruj</button>
            </form>
        </section>

        <section aria-labelledby="shelf-list-heading">
            <h2 id="shelf-list-heading" class="section-title">Kosmetyki na półce</h2>

            <?php if (empty($products)): ?>
                <div class="card">
                    <p class="muted">Półka jest jeszcze pusta. Kliknij „+ Dodaj kosmetyk”, aby dodać pierwszy produkt.</p>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($products as $product): ?>
                        <?php
                        $status = $product->getStatus();
                        $badgeClass = match ($status) {
                            'expiring' => 'badge--warning',
                            'fresh' => 'badge--success',
                            default => '',
                        };
                        $statusLabel = match ($status) {
                            'expiring' => 'Alert PAO • Kończy się',
                            'fresh' => 'Świeży',
                            default => 'W użyciu',
                        };
                        ?>
                        <article class="card product-card">
                            <p class="badge <?= $badgeClass ?>">
                                <?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <h3><?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?></h3>

                            <?php if ($product->getDescription() !== null): ?>
                                <p class="muted"><?= htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>

                            <p class="muted">
                                <small>Dodano: <?= htmlspecialchars($product->getCreatedAt()?->format('Y-m-d H:i') ?? '', ENT_QUOTES, 'UTF-8') ?></small>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
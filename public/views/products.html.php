<?php
$search = $search ?? '';
$sort = $sort ?? 'newest';

$statusLabels = [
    'fresh' => ['label' => 'Świeży', 'class' => 'badge badge--success'],
    'active' => ['label' => 'W użyciu', 'class' => 'badge'],
    'expiring' => ['label' => 'Blisko daty', 'class' => 'badge badge--warning'],
];
?>
<div class="app-shell">
    <?php require __DIR__ . '/partials/sidebar.html.php'; ?>

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Twoja kolekcja</p>
                <h1>Wirtualna półka</h1>
                <p class="muted">Zarządzaj otwartymi kosmetykami, sprawdzaj status i termin przydatności.</p>
            </div>
            <div>
                <a href="/products/create" class="btn">+ Dodaj kosmetyk</a>
            </div>
        </header>

        <section class="card">
            <form method="GET" action="/products" class="filter-bar">
                <div class="field">
                    <label for="q">Szukaj wg nazwy lub składnika:</label>
                    <input
                        type="search"
                        id="q"
                        name="q"
                        class="input"
                        value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="np. kwas glikolowy, wąkrota..."
                    >
                </div>

                <div class="field">
                    <label for="sort">Sortuj:</label>
                    <select id="sort" name="sort" class="input">
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Najnowsze na półce</option>
                        <option value="status" <?= $sort === 'status' ? 'selected' : '' ?>>Pilność (najpierw kończące się)</option>
                        <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Alfabetycznie (A–Z)</option>
                        <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Najstarsze na półce</option>
                    </select>
                </div>

                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" class="btn">Filtruj</button>
                    <?php if ($search !== '' || $sort !== 'newest'): ?>
                        <a href="/products" class="btn btn--secondary">Wyczyść</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <?php if (empty($products)): ?>
            <section class="card">
                <p class="muted">
                    <?= $search !== '' ? 'Brak kosmetyków pasujących do wyszukiwania.' : 'Twoja półka jest jeszcze pusta. Dodaj pierwszy kosmetyk!' ?>
                </p>
            </section>
        <?php else: ?>
            <section class="grid">
                <?php foreach ($products as $product): ?>
                    <?php
                    $statusInfo = $statusLabels[$product->getStatus()] ?? ['label' => $product->getStatus(), 'class' => 'badge'];
                    ?>
                    <article class="card" style="display: flex; flex-direction: column; justify-content: space-between; gap: 1rem;">
                        <div>
                            <p class="<?= htmlspecialchars($statusInfo['class'], ENT_QUOTES, 'UTF-8') ?>">
                                <?= htmlspecialchars($statusInfo['label'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <h2><?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?></h2>
                            <?php if ($product->getDescription() !== null): ?>
                                <p class="muted"><?= htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endif; ?>
                        </div>

                        <div style="display: flex; gap: 0.5rem; align-items: center; padding-top: 0.75rem; border-top: 1px solid rgba(128, 128, 128, 0.2);">
                            <form method="POST" action="/products/status" style="flex: 1; margin: 0;">
                                <input type="hidden" name="id" value="<?= (int) $product->getId() ?>">
                                <select
                                    name="status"
                                    class="input"
                                    aria-label="Zmień status kosmetyku"
                                    onchange="this.form.submit()"
                                    style="padding: 0.4rem 0.65rem; font-size: 0.85rem;"
                                >
                                    <option value="fresh" <?= $product->getStatus() === 'fresh' ? 'selected' : '' ?>>Świeży</option>
                                    <option value="active" <?= $product->getStatus() === 'active' ? 'selected' : '' ?>>W użyciu</option>
                                    <option value="expiring" <?= $product->getStatus() === 'expiring' ? 'selected' : '' ?>>Blisko daty</option>
                                </select>
                            </form>

                            <form method="POST" action="/products/delete" style="margin: 0;" onsubmit="return confirm('Na pewno usunąć ten kosmetyk z półki?');">
                                <input type="hidden" name="id" value="<?= (int) $product->getId() ?>">
                                <button type="submit" class="btn btn--secondary" style="padding: 0.4rem 0.75rem; font-size: 0.85rem;">
                                    Usuń
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</div>
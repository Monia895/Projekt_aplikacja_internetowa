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
                    <article class="card">
                        <p class="<?= htmlspecialchars($statusInfo['class'], ENT_QUOTES, 'UTF-8') ?>">
                            <?= htmlspecialchars($statusInfo['label'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <h2><?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?></h2>
                        <?php if ($product->getDescription() !== null): ?>
                            <p class="muted"><?= htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</div>
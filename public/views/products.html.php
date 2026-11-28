<section class="page-header">
    <h1>Wirtualna półka</h1>
    <p>Twoje kosmetyki zapisane w bazie PostgreSQL.</p>
</section>

<?php if (!empty($error)): ?>
    <div class="alert-error" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<section class="card">
    <h2>Dodaj kosmetyk</h2>
    <form method="POST" action="/products" class="product-form">
        <div class="form-group">
            <label for="name">Nazwa kosmetyku</label>
            <input type="text" id="name" name="name" required maxlength="150" placeholder="np. Serum z niacynamidem 10%">
        </div>

        <div class="form-group">
            <label for="description">Opis / składniki aktywne</label>
            <textarea id="description" name="description" rows="3" placeholder="Opcjonalny opis..."></textarea>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="fresh">Świeży (fresh)</option>
                <option value="active" selected>W użyciu (active)</option>
                <option value="expiring">Kończy się / blisko daty (expiring)</option>
            </select>
        </div>

        <button type="submit" class="btn">Dodaj na półkę</button>
    </form>
</section>

<section class="products-grid">
    <?php if (empty($products)): ?>
        <p>Półka jest jeszcze pusta. Dodaj pierwszy kosmetyk powyżej.</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <article class="card product-card">
                <div class="product-card-header">
                    <h3><?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?></h3>
                    <span class="badge badge-<?= htmlspecialchars($product->getStatus(), ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($product->getStatus(), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>

                <?php if ($product->getDescription() !== null): ?>
                    <p><?= htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <small>
                    Dodano: <?= htmlspecialchars($product->getCreatedAt()?->format('Y-m-d H:i') ?? '', ENT_QUOTES, 'UTF-8') ?>
                </small>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
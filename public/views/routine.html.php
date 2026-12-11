<?php
use App\Model\RoutineItem;

$products = $products ?? [];
$morningItems = $morningItems ?? [];
$eveningItems = $eveningItems ?? [];
?>
<div class="app-shell">
    <?php require __DIR__ . '/partials/sidebar.html.php'; ?>

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Plan pielęgnacji • Powiązany z Wirtualną półką</p>
                <h1>Rutyna pielęgnacyjna</h1>
                <p class="muted">Ułóż kolejność nakładania swoich kosmetyków na rano i wieczór.</p>
            </div>
            <div>
                <a href="/products" class="btn btn--secondary">Zarządzaj półką</a>
            </div>
        </header>

        <?php if (!empty($success)): ?>
            <div class="card" role="status">
                <p class="badge badge--success">Zaktualizowano</p>
                <p><?= htmlspecialchars((string) $success, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="card auth-form__errors" role="alert">
                <p class="badge badge--warning">Uwaga</p>
                <p><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        <?php endif; ?>

        <section class="card">
            <h2 style="margin-bottom: 1rem;">Dodaj kosmetyk do planu</h2>

            <?php if ($products === []): ?>
                <p class="muted" style="margin-bottom: 1rem;">
                    Nie masz jeszcze żadnych kosmetyków na Wirtualnej półce, które można dodać do rutyny.
                </p>
                <a href="/products/create" class="btn">+ Dodaj pierwszy kosmetyk</a>
            <?php else: ?>
                <form method="POST" action="/routine/add" class="filter-bar">
                    <input
                        type="hidden"
                        name="csrfToken"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <div class="field">
                        <label for="product_id">Kosmetyk z półki</label>
                        <select id="product_id" name="product_id" class="input" required>
                            <?php foreach ($products as $product): ?>
                                <option value="<?= (int) $product->getId() ?>">
                                    <?= htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="time_of_day">Pora dnia</label>
                        <select id="time_of_day" name="time_of_day" class="input" required>
                            <?php foreach (RoutineItem::TIMES_OF_DAY as $value => $label): ?>
                                <option value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>">
                                    <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="step_order">Kolejność kroku</label>
                        <select id="step_order" name="step_order" class="input" required>
                            <?php foreach (RoutineItem::STEPS as $stepNum => $stepLabel): ?>
                                <option value="<?= (int) $stepNum ?>">
                                    <?= htmlspecialchars($stepLabel, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="field">
                        <label for="notes">Notatka (opcjonalnie)</label>
                        <input
                            type="text"
                            id="notes"
                            name="notes"
                            class="input"
                            maxlength="255"
                            placeholder="np. stosować co 2. dzień na suchą skórę"
                        >
                    </div>

                    <div>
                        <button type="submit" class="btn">+ Dodaj do rutyny</button>
                    </div>
                </form>
            <?php endif; ?>
        </section>

        <section class="grid">
            <?php
            $sections = [
                ['title' => 'Rutyna poranna (AM)', 'badge' => 'Dzień • Ochrona', 'items' => $morningItems, 'empty' => 'Brak przypisanych kosmetyków na rano.'],
                ['title' => 'Rutyna wieczorna (PM)', 'badge' => 'Noc • Regeneracja', 'items' => $eveningItems, 'empty' => 'Brak przypisanych kosmetyków na wieczór.'],
            ];
            ?>
            <?php foreach ($sections as $section): ?>
                <article class="card">
                    <p class="badge"><?= htmlspecialchars($section['badge'], ENT_QUOTES, 'UTF-8') ?></p>
                    <h2 style="margin-bottom: 1rem;"><?= htmlspecialchars($section['title'], ENT_QUOTES, 'UTF-8') ?></h2>

                    <?php if ($section['items'] === []): ?>
                        <p class="muted"><?= htmlspecialchars($section['empty'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 0.85rem;">
                            <?php foreach ($section['items'] as $item): ?>
                                <div style="padding: 0.85rem; border: 1px solid rgba(128, 128, 128, 0.22); border-radius: 12px; display: flex; justify-content: space-between; align-items: flex-start; gap: 0.75rem;">
                                    <div>
                                        <p class="muted" style="font-size: 0.82rem; font-weight: 600;">
                                            <?= htmlspecialchars($item->getStepLabel(), ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                        <p style="font-weight: 600; margin: 0.2rem 0;">
                                            <?= htmlspecialchars($item->getProductName(), ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                        <?php if ($item->getProductStatus() === 'expiring'): ?>
                                            <p class="badge badge--warning" style="margin-top: 0.25rem;">Blisko daty ważności</p>
                                        <?php endif; ?>
                                        <?php if ($item->getNotes() !== null): ?>
                                            <p class="muted" style="font-size: 0.88rem; margin-top: 0.3rem;">
                                                <?= htmlspecialchars($item->getNotes(), ENT_QUOTES, 'UTF-8') ?>
                                            </p>
                                        <?php endif; ?>
                                    </div>

                                    <form method="POST" action="/routine/delete" style="margin: 0;">
                                        <input
                                            type="hidden"
                                            name="csrfToken"
                                            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                                        >
                                        <input type="hidden" name="id" value="<?= (int) $item->getId() ?>">
                                        <button type="submit" class="btn btn--secondary" style="padding: 0.35rem 0.65rem; font-size: 0.82rem;">
                                            Usuń
                                        </button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
</div>
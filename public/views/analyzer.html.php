<?php
$productName = $productName ?? '';
$rawInci = $rawInci ?? '';
$analysisResult = $analysisResult ?? null;
?>
<div class="app-shell">
    <?php require __DIR__ . '/partials/sidebar.html.php'; ?>

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Tryb zakupowy • Weryfikacja formuły na żywo</p>
                <h1>Analiza składu INCI</h1>
                <p class="muted">Sprawdź kosmetyk przed zakupem w drogerii lub online i dopasuj go do swojego profilu cery.</p>
            </div>
        </header>

        <?php if (($errors ?? []) !== []): ?>
            <div class="card auth-form__errors" role="alert">
                <p class="badge badge--warning">Uzupełnij dane</p>
                <ul style="margin: 0.5rem 0 0 1.25rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <section class="grid">
            <article class="card">
                <h2 style="margin-bottom: 1rem;">Wklej skład produktu</h2>

                <form method="POST" action="/analyzer">
                    <input
                        type="hidden"
                        name="csrfToken"
                        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <div class="field">
                        <label for="product_name">Nazwa produktu:</label>
                        <input
                            type="text"
                            id="product_name"
                            name="product_name"
                            class="input"
                            value="<?= htmlspecialchars($productName, ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="np. The Ordinary - Niacinamide 10% + Zinc 1%"
                        >
                    </div>

                    <div class="field">
                        <label for="inci">Pełna formuła INCI:</label>
                        <textarea
                            id="inci"
                            name="inci"
                            class="input"
                            rows="7"
                            required
                            placeholder="np. Aqua (Water), Niacinamide, Pentylene Glycol, Zinc PCA, Dimethyl Isosorbide, Tamarindus Indica Seed Gum, Xanthan Gum..."
                        ><?= htmlspecialchars($rawInci, ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div style="margin-top: 1.25rem; display: flex; gap: 0.75rem; flex-wrap: wrap;">
                        <button type="submit" class="btn">Analizuj skład INCI</button>
                        <?php if ($rawInci !== ''): ?>
                            <a href="/analyzer" class="btn btn--secondary">Wyczyść</a>
                        <?php endif; ?>
                    </div>
                </form>

                <?php if ($analysisResult !== null): ?>
                    <div style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid rgba(128, 128, 128, 0.2);">
                        <form method="POST" action="/analyzer/save" style="margin: 0;">
                            <input
                                type="hidden"
                                name="csrfToken"
                                value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <input
                                type="hidden"
                                name="name"
                                value="<?= htmlspecialchars($productName !== '' ? $productName : 'Kosmetyk z analizy INCI', ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <input
                                type="hidden"
                                name="description"
                                value="<?= htmlspecialchars($analysisResult['autoDescription'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                            <button type="submit" class="btn btn--secondary">
                                + Dodaj ten kosmetyk na Wirtualną półkę
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </article>

            <div style="display: flex; flex-direction: column; gap: 1.25rem;">
                <?php if ($analysisResult === null): ?>
                    <article class="card">
                        <p class="badge">Gotowy do analizy</p>
                        <h2>Jak działa weryfikacja?</h2>
                        <p class="muted" style="margin-top: 0.5rem;">
                            Wklej skład INCI z opakowania lub strony sklepu. System rozpozna grupy substancji aktywnych i drażniących,
                            porówna je z Twoim zapisanym profilem cery oraz sprawdzi konflikty z kosmetykami na Twojej półce.
                        </p>
                    </article>
                <?php else: ?>
                    <article class="card">
                        <p class="badge <?= $analysisResult['profileStatus'] === 'warning' ? 'badge--warning' : ($analysisResult['profileStatus'] === 'success' ? 'badge--success' : '') ?>">
                            <?= htmlspecialchars($analysisResult['profileBadge'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <h2>Twój profil skóry</h2>
                        <ul style="margin: 0.65rem 0 0 1.2rem; display: flex; flex-direction: column; gap: 0.45rem;">
                            <?php foreach ($analysisResult['profileMessages'] as $msg): ?>
                                <li><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>

                    <article class="card">
                        <p class="badge <?= $analysisResult['conflictStatus'] === 'warning' ? 'badge--warning' : 'badge--success' ?>">
                            <?= htmlspecialchars($analysisResult['conflictBadge'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                        <h2>Konflikty z półką i rutyną</h2>
                        <ul style="margin: 0.65rem 0 0 1.2rem; display: flex; flex-direction: column; gap: 0.45rem;">
                            <?php foreach ($analysisResult['conflictMessages'] as $msg): ?>
                                <li><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </article>

                    <article class="card">
                        <p class="badge">Rozpoznane grupy INCI</p>
                        <h2>Kluczowe składniki w formule</h2>
                        <?php if ($analysisResult['detected'] === []): ?>
                            <p class="muted" style="margin-top: 0.5rem;">
                                Formuła ma neutralną bazę — nie wykryto silnych kwasów, retinoidów ani drażniących substancji zapachowych.
                            </p>
                        <?php else: ?>
                            <div style="margin-top: 0.75rem; display: flex; flex-direction: column; gap: 0.7rem;">
                                <?php foreach ($analysisResult['detected'] as $item): ?>
                                    <div style="padding-bottom: 0.65rem; border-bottom: 1px solid rgba(128, 128, 128, 0.15);">
                                        <p style="font-weight: 600;">
                                            <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                                            <?php if ($item['highConcentration']): ?>
                                                <span class="muted" style="font-size: 0.82rem; font-weight: 400;">(wysokie stężenie — początek składu)</span>
                                            <?php endif; ?>
                                        </p>
                                        <p class="muted" style="font-size: 0.9rem; margin-top: 0.2rem;">
                                            <?= htmlspecialchars($item['summary'], ENT_QUOTES, 'UTF-8') ?>
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </article>
                <?php endif; ?>
            </div>
        </section>
    </main>
</div>
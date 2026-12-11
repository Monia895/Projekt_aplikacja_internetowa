<?php
use App\Model\SkinProfile;

$selectedSkinType = $selectedSkinType ?? '';
$selectedSensitivity = $selectedSensitivity ?? '';
$selectedGoals = $selectedGoals ?? [];
?>
<div class="app-shell">
    <?php require __DIR__ . '/partials/sidebar.html.php'; ?>

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Diagnostyka • Relacja 1:1 z Twoim kontem</p>
                <h1>Ankieta i profil skóry</h1>
                <p class="muted">Określ typ cery, wrażliwość i cele pielęgnacyjne, aby dopasować kosmetyki na półce.</p>
            </div>
        </header>

        <?php if (!empty($success)): ?>
            <div class="card" role="status">
                <p class="badge badge--success">Zapisano</p>
                <p><?= htmlspecialchars((string) $success, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        <?php endif; ?>

        <?php if (($errors ?? []) !== []): ?>
            <div class="card auth-form__errors" role="alert">
                <p class="badge badge--warning">Uzupełnij brakujące pola</p>
                <ul style="margin: 0.5rem 0 0 1.25rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <section class="card">
            <form method="POST" action="/quiz">
                <input
                    type="hidden"
                    name="csrfToken"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="field">
                    <label for="skin_type">1. Jaki jest Twój główny typ cery?</label>
                    <select id="skin_type" name="skin_type" class="input" required>
                        <option value="" disabled <?= $selectedSkinType === '' ? 'selected' : '' ?>>— Wybierz typ cery —</option>
                        <?php foreach (SkinProfile::SKIN_TYPES as $value => $label): ?>
                            <option value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>" <?= $selectedSkinType === $value ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="sensitivity_level">2. Jak oceniasz poziom wrażliwości skóry?</label>
                    <select id="sensitivity_level" name="sensitivity_level" class="input" required>
                        <option value="" disabled <?= $selectedSensitivity === '' ? 'selected' : '' ?>>— Wybierz poziom wrażliwości —</option>
                        <?php foreach (SkinProfile::SENSITIVITY_LEVELS as $value => $label): ?>
                            <option value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>" <?= $selectedSensitivity === $value ? 'selected' : '' ?>>
                                <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label>3. Twoje główne cele pielęgnacyjne (możesz wybrać kilka):</label>
                    <div style="display: flex; flex-direction: column; gap: 0.55rem; margin-top: 0.25rem;">
                        <?php foreach (SkinProfile::AVAILABLE_GOALS as $value => $label): ?>
                            <label style="display: flex; align-items: center; gap: 0.6rem; font-weight: 400; cursor: pointer;">
                                <input
                                    type="checkbox"
                                    name="goals[]"
                                    value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= in_array($value, $selectedGoals, true) ? 'checked' : '' ?>
                                    style="width: auto;"
                                >
                                <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem; align-items: center;">
                    <button type="submit" class="btn">Zapisz profil skóry</button>
                    <a href="/" class="btn btn--secondary">Wróć do panelu</a>
                </div>
            </form>
        </section>
    </main>
</div>
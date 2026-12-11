<?php
$form = $form ?? ['name' => '', 'email' => ''];
?>
<div class="app-shell">
    <?php require __DIR__ . '/partials/sidebar.html.php'; ?>

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Konto SkinHarmony</p>
                <h1>Utwórz konto</h1>
                <p class="muted">Zarejestruj się, aby zarządzać swoją wirtualną półką kosmetyków.</p>
            </div>
        </header>

        <?php if (($errors ?? []) !== []): ?>
            <div class="card auth-form__errors" role="alert">
                <p class="badge badge--warning">Popraw błędy w formularzu</p>
                <ul style="margin: 0.5rem 0 0 1.25rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <section class="card">
            <form method="POST" action="/register">
                <input
                    type="hidden"
                    name="csrfToken"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="field">
                    <label for="name">Imię i nazwisko</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="input"
                        required
                        maxlength="120"
                        value="<?= htmlspecialchars((string) ($form['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="np. Anna Nowak"
                    >
                </div>

                <div class="field">
                    <label for="email">Adres e-mail</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="input"
                        required
                        maxlength="255"
                        value="<?= htmlspecialchars((string) ($form['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="anna@example.com"
                    >
                </div>

                <div class="field">
                    <label for="password">Hasło (min. 8 znaków)</label>
                    <input type="password" id="password" name="password" class="input" required minlength="8">
                </div>

                <div class="field">
                    <label for="passwordConfirmation">Powtórz hasło</label>
                    <input type="password" id="passwordConfirmation" name="passwordConfirmation" class="input" required minlength="8">
                </div>

                <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem; align-items: center;">
                    <button type="submit" class="btn">Zarejestruj się</button>
                    <a href="/login" class="btn btn--secondary">Mam już konto</a>
                </div>
            </form>
        </section>
    </main>
</div>
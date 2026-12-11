<?php
$email = $email ?? '';
?>
<div class="app-shell">
    <?php require __DIR__ . '/partials/sidebar.html.php'; ?>

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Konto SkinHarmony</p>
                <h1>Zaloguj się</h1>
                <p class="muted">Wpisz swój e-mail i hasło, aby przejść do aplikacji.</p>
            </div>
        </header>

        <?php if (!empty($success)): ?>
            <div class="card" role="status">
                <p class="badge badge--success">Sukces</p>
                <p><?= htmlspecialchars((string) $success, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        <?php endif; ?>

        <?php if (($errors ?? []) !== []): ?>
            <div class="card auth-form__errors" role="alert">
                <p class="badge badge--warning">Błąd logowania</p>
                <ul style="margin: 0.5rem 0 0 1.25rem;">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <section class="card">
            <form method="POST" action="/login">
                <input
                    type="hidden"
                    name="csrfToken"
                    value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
                >

                <div class="field">
                    <label for="email">Adres e-mail</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="input"
                        required
                        value="<?= htmlspecialchars((string) $email, ENT_QUOTES, 'UTF-8') ?>"
                        placeholder="anna@example.com"
                    >
                </div>

                <div class="field">
                    <label for="password">Hasło</label>
                    <input type="password" id="password" name="password" class="input" required>
                </div>

                <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem; align-items: center;">
                    <button type="submit" class="btn">Zaloguj się</button>
                    <a href="/register" class="btn btn--secondary">Utwórz konto</a>
                </div>
            </form>
        </section>
    </main>
</div>
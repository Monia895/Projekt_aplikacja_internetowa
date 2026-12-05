<div class="app-shell">
    <nav class="sidebar" aria-label="Nawigacja główna">
        <a href="/" class="brand">SkinHarmony</a>
        <ul class="nav-list">
            <li><a href="/login" class="nav-link" aria-current="page">Logowanie</a></li>
            <li><a href="/register" class="nav-link">Rejestracja</a></li>
        </ul>
    </nav>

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
                <p><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="card" role="alert">
                <p class="badge badge--warning">Błąd</p>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        <?php endif; ?>

        <section class="card">
            <form method="POST" action="/login">
                <div class="field">
                    <label for="email">Adres e-mail</label>
                    <input type="email" id="email" name="email" class="input" required placeholder="anna@example.com">
                </div>

                <div class="field" style="margin-top: 1rem;">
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
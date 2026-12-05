<div class="app-shell">
    <nav class="sidebar" aria-label="Nawigacja główna">
        <a href="/" class="brand">SkinHarmony</a>
        <ul class="nav-list">
            <li><a href="/login" class="nav-link">Logowanie</a></li>
            <li><a href="/register" class="nav-link" aria-current="page">Rejestracja</a></li>
        </ul>
    </nav>

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Konto SkinHarmony</p>
                <h1>Utwórz konto</h1>
                <p class="muted">Zarejestruj się, aby zarządzać swoją wirtualną półką kosmetyków.</p>
            </div>
        </header>

        <?php if (!empty($error)): ?>
            <div class="card" role="alert">
                <p class="badge badge--warning">Błąd</p>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        <?php endif; ?>

        <section class="card">
            <form method="POST" action="/register">
                <div class="field">
                    <label for="name">Imię</label>
                    <input type="text" id="name" name="name" class="input" required maxlength="100" placeholder="np. Anna">
                </div>

                <div class="field" style="margin-top: 1rem;">
                    <label for="email">Adres e-mail</label>
                    <input type="email" id="email" name="email" class="input" required maxlength="255" placeholder="anna@example.com">
                </div>

                <div class="field" style="margin-top: 1rem;">
                    <label for="password">Hasło (min. 6 znaków)</label>
                    <input type="password" id="password" name="password" class="input" required minlength="6">
                </div>

                <div class="field" style="margin-top: 1rem;">
                    <label for="confirm_password">Powtórz hasło</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="input" required minlength="6">
                </div>

                <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem; align-items: center;">
                    <button type="submit" class="btn">Zarejestruj się</button>
                    <a href="/login" class="btn btn--secondary">Mam już konto</a>
                </div>
            </form>
        </section>
    </main>
</div>
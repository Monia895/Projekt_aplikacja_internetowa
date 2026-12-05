<div class="app-shell">
    <nav class="sidebar" aria-label="Nawigacja główna">
        <a href="/" class="brand">SkinHarmony</a>
        <ul class="nav-list">
            <li><a href="/" class="nav-link">Panel główny</a></li>
            <li><a href="/quiz" class="nav-link">Ankieta i profil skóry</a></li>
            <li><a href="/products" class="nav-link" aria-current="page">Wirtualna półka</a></li>
            <li><a href="/routine" class="nav-link">Rutyna pielęgnacyjna</a></li>
            <li><a href="/analyzer" class="nav-link">Analiza składu INCI</a></li>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <li style="margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid rgba(0,0,0,0.08);">
                    <span class="muted" style="display: block; font-size: 0.85rem; margin-bottom: 0.5rem;">
                        Zalogowano jako: <strong><?= htmlspecialchars((string) ($_SESSION['user_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                    </span>
                    <a href="/logout" class="nav-link">Wyloguj się</a>
                </li>
            <?php else: ?>
                <li><a href="/login" class="nav-link">Logowanie</a></li>
                <li><a href="/register" class="nav-link">Rejestracja</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Wirtualna półka</p>
                <h1>Dodaj kosmetyk</h1>
                <p class="muted">Uzupełnij dane produktu, aby zapisać go na swojej półce.</p>
            </div>
        </header>

        <?php if (!empty($error)): ?>
            <div class="card" role="alert">
                <p class="badge badge--warning">Błąd</p>
                <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        <?php endif; ?>

        <section class="card">
            <form method="POST" action="/products/create" class="product-form">
                <div class="field">
                    <label for="name">Nazwa kosmetyku</label>
                    <input type="text" id="name" name="name" class="input" required maxlength="150" placeholder="np. Serum z niacynamidem 10%">
                </div>

                <div class="field" style="margin-top: 1rem;">
                    <label for="description">Opis / składniki aktywne</label>
                    <textarea id="description" name="description" class="input" rows="3" placeholder="Opcjonalny opis..."></textarea>
                </div>

                <div class="field" style="margin-top: 1rem;">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="input">
                        <option value="fresh">Świeży (fresh)</option>
                        <option value="active" selected>W użyciu (active)</option>
                        <option value="expiring">Kończy się / blisko daty (expiring)</option>
                    </select>
                </div>

                <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem;">
                    <button type="submit" class="btn">Dodaj na półkę</button>
                    <a href="/products" class="btn btn--secondary">Anuluj</a>
                </div>
            </form>
        </section>
    </main>
</div>
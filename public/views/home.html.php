<div class="app-shell">
    <nav class="sidebar" aria-label="Nawigacja główna">
        <a href="/" class="brand">SkinHarmony</a>
        <ul class="nav-list">
            <li><a href="/" class="nav-link" aria-current="page">Panel główny</a></li>
            <li><a href="/quiz" class="nav-link">Ankieta i profil skóry</a></li>
            <li><a href="/products" class="nav-link">Wirtualna półka</a></li>
            <li><a href="/routine" class="nav-link">Rutyna pielęgnacyjna</a></li>
            <li><a href="/analyzer" class="nav-link">Analiza składu INCI</a></li>
        </ul>
    </nav>

    <main class="page">
        <header class="hero card">
            <div class="hero-copy">
                <p class="eyebrow">Dzienny raport biometryczny</p>
                <h1>Cześć, <?= htmlspecialchars($userName) ?>!</h1>
                <p class="muted">Zadbaj dziś o swoją skórę z pełną czułością. Równowaga hydrolipidowa stabilizuje się.</p>
            </div>

            <section class="score-box" aria-label="Kondycja cery">
                <p class="score-value"><?= (int) $skinScore ?><span>/100</span></p>
                <div>
                    <h2 class="score-title">Stan: <?= htmlspecialchars($skinStatus) ?></h2>
                    <p class="muted">Nawilżenie w normie (68%). Lekkie zaczerwienienie strefy policzkowej.</p>
                </div>
            </section>
        </header>

        <div class="dashboard-grid">
            <section class="routines-section" aria-labelledby="routines-heading">
                <h2 id="routines-heading" class="section-title">Dzisiejsza pielęgnacja</h2>

                <div class="routines-grid">
                    <article class="card">
                        <p class="badge badge--success">Ukończono o 08:15 (4/4)</p>
                        <h3>Poranna rutyna</h3>
                        <ol class="step-list">
                            <li><strong>Oczyszczanie</strong> – Emulsja lipidowa</li>
                            <li><strong>Antyoksydacja</strong> – Geek &amp; Gorgeous C-Glow 15% Vit C</li>
                            <li><strong>Nawilżanie</strong> – Hydro-żel z kwasem hialuronowym</li>
                            <li><strong>Fotoprotekcja</strong> – SPF 50+ Invisible Fluid</li>
                        </ol>
                        <p class="muted">Ochrona SPF aktywna do ok. 16:00.</p>
                    </article>

                    <article class="card">
                        <p class="badge">Planowana na 21:30</p>
                        <h3>Wieczorna rutyna</h3>
                        <ol class="step-list">
                            <li><strong>Demakijaż i mycie</strong> – Olejek hydrofilowy</li>
                            <li><strong>Odbudowa</strong> – Serum z kompleksem ceramidów</li>
                            <li><strong>Okluzja</strong> – Purito Dermide Cica Barrier Sleeping Pack</li>
                        </ol>
                        <a href="/routine" class="btn">Rozpocznij wieczorny rytuał</a>
                    </article>
                </div>
            </section>

            <aside class="sidebar-widgets" aria-labelledby="alerts-heading">
                <section class="card alert-card">
                    <h2 id="alerts-heading" class="section-title">Alerty i PAO</h2>
                    <p class="badge badge--warning">Zostało <?= (int) $paoAlertDaysLeft ?> dni (PAO: 3M)</p>
                    <h3>Geek &amp; Gorgeous C-Glow 15% Vitamin C</h3>
                    <p class="muted">Zbliża się koniec okresu ważności po otwarciu.</p>
                    <a href="/products/1" class="btn btn--secondary">Zobacz szczegóły produktu</a>
                </section>

                <section class="card" aria-labelledby="quick-actions-heading">
                    <h2 id="quick-actions-heading" class="section-title">Szybkie akcje</h2>
                    <div class="actions">
                        <a href="/products" class="btn btn--secondary">Wirtualna półka</a>
                        <a href="/quiz" class="btn btn--secondary">Zbadaj cerę</a>
                        <a href="/analyzer" class="btn btn--secondary">Sprawdź INCI</a>
                    </div>
                </section>
            </aside>
        </div>

        <section class="card inventory-card" aria-labelledby="inventory-heading">
            <div class="inventory-header">
                <h2 id="inventory-heading" class="section-title">Twoje kosmetyki</h2>
                <a href="/products" class="text-link">Przejdź do wirtualnej półki &rarr;</a>
            </div>
            <ul class="stats-grid">
                <li class="stat-item">
                    <span class="stat-number"><?= (int) $activeProductsCount ?></span>
                    <span class="muted">Aktywnych produktów na półce</span>
                </li>
                <li class="stat-item">
                    <span class="stat-number"><?= (int) $openedThisMonthCount ?></span>
                    <span class="muted">Otwartych w tym miesiącu</span>
                </li>
            </ul>
        </section>
    </main>
</div>
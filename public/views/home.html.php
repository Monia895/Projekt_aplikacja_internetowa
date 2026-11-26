<nav aria-label="Nawigacja główna">
    <a href="/">SkinHarmony</a>
    <ul>
        <li><a href="/" aria-current="page">Panel główny</a></li>
        <li><a href="/quiz">Ankieta i profil skóry</a></li>
        <li><a href="/products">Wirtualna półka</a></li>
        <li><a href="/routine">Rutyna pielęgnacyjna</a></li>
        <li><a href="/analyzer">Analiza składu INCI</a></li>
    </ul>
</nav>

<main>
    <header>
        <p>Dzienny raport biometryczny</p>
        <h1>Cześć, <?= htmlspecialchars($userName) ?>!</h1>
        <p>Zadbaj dziś o swoją skórę z pełną czułością. Równowaga hydrolipidowa stabilizuje się.</p>

        <section aria-label="Kondycja cery">
            <h2>Kondycja cery: <?= (int) $skinScore ?>/100</h2>
            <p>Stan: <strong><?= htmlspecialchars($skinStatus) ?></strong></p>
            <p>Nawilżenie w normie (68%). Lekkie zaczerwienienie strefy policzkowej.</p>
        </section>
    </header>

    <section aria-labelledby="routines-heading">
        <h2 id="routines-heading">Dzisiejsza pielęgnacja</h2>

        <article>
            <h3>Poranna rutyna</h3>
            <p>Ukończono o 08:15 (4/4 kroki)</p>
            <ol>
                <li>Oczyszczanie – Emulsja lipidowa</li>
                <li>Antyoksydacja – Geek &amp; Gorgeous C-Glow 15% Vit C</li>
                <li>Nawilżanie – Hydro-żel z kwasem hialuronowym</li>
                <li>Fotoprotekcja – SPF 50+ Invisible Fluid</li>
            </ol>
            <p>Ochrona SPF aktywna do ok. 16:00.</p>
        </article>

        <article>
            <h3>Wieczorna rutyna</h3>
            <p>Planowana na 21:30 (3 kroki regenerujące)</p>
            <ol>
                <li>Demakijaż i mycie – Olejek hydrofilowy</li>
                <li>Odbudowa – Serum z kompleksem ceramidów</li>
                <li>Okluzja – Purito Dermide Cica Barrier Sleeping Pack</li>
            </ol>
            <a href="/quiz">Rozpocznij wieczorny rytuał</a>
        </article>
    </section>

    <section aria-labelledby="inventory-heading">
        <h2 id="inventory-heading">Twoje kosmetyki</h2>
        <ul>
            <li>Aktywne produkty na półce: <strong><?= (int) $activeProductsCount ?></strong></li>
            <li>Otwarte w tym miesiącu: <strong><?= (int) $openedThisMonthCount ?></strong></li>
        </ul>
        <a href="/products">Przejdź do wirtualnej półki</a>
    </section>

    <aside aria-labelledby="alerts-heading">
        <h2 id="alerts-heading">Alerty i PAO</h2>
        <article>
            <h3>Geek &amp; Gorgeous C-Glow 15% Vitamin C</h3>
            <p>Zostało <strong><?= (int) $paoAlertDaysLeft ?> dni</strong> okresu ważności po otwarciu (PAO: 3M).</p>
            <a href="/products/1">Zobacz szczegóły produktu</a>
        </article>
    </aside>

    <section aria-labelledby="quick-actions-heading">
        <h2 id="quick-actions-heading">Szybkie akcje</h2>
        <ul>
            <li><a href="/products">Przeglądaj wirtualną półkę</a></li>
            <li><a href="/quiz">Zbadaj cerę (Ankieta)</a></li>
        </ul>
    </section>
</main>
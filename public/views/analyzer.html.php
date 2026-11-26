<div class="app-shell">
    <nav class="sidebar" aria-label="Nawigacja główna">
        <a href="/" class="brand">SkinHarmony</a>
        <ul class="nav-list">
            <li><a href="/" class="nav-link">Panel główny</a></li>
            <li><a href="/quiz" class="nav-link">Ankieta i profil skóry</a></li>
            <li><a href="/products" class="nav-link">Wirtualna półka</a></li>
            <li><a href="/routine" class="nav-link">Rutyna pielęgnacyjna</a></li>
            <li><a href="/analyzer" class="nav-link" aria-current="page">Analiza składu INCI</a></li>
        </ul>
    </nav>

    <main class="page">
        <header class="card">
            <p class="eyebrow">Tryb zakupowy &bull; Weryfikacja formuły na żywo</p>
            <h1>Analiza składu INCI</h1>
            <p class="muted">Sprawdź kosmetyk przed zakupem w drogerii lub online i dopasuj go do swojego profilu cery.</p>
        </header>

        <div class="dashboard-grid">
            <section class="card" aria-labelledby="inci-form-heading">
                <h2 id="inci-form-heading" class="section-title">Wklej skład produktu</h2>
                <form action="/analyzer" method="post" class="form-stack">
                    <div class="field">
                        <label for="product-name">Nazwa produktu:</label>
                        <input type="text" id="product-name" name="product_name" class="input" value="The Ordinary - Niacinamide 10% + Zinc 1%">
                    </div>

                    <div class="field">
                        <label for="inci-list">Pełna formuła INCI:</label>
                        <textarea id="inci-list" name="inci" rows="5" class="input">Aqua (Water), Niacinamide, Pentylene Glycol, Zinc PCA, Dimethyl Isosorbide, Tamarindus Indica Seed Gum, Xanthan Gum, Isoceteth-20, Ethoxydiglycol, Phenoxyethanol, Chlorphenesin.</textarea>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn">Analizuj skład INCI</button>
                    </div>
                </form>
            </section>

            <section class="form-stack" aria-labelledby="analysis-result-heading">
                <article class="card">
                    <p class="badge badge--warning">Wymaga ostrożności</p>
                    <h2 id="analysis-result-heading" class="section-title">Twój profil skóry</h2>
                    <p class="muted"><strong>Wysokie stężenie Niacynamidu (10%)</strong> – Twój limit w profilu to &le;5%. Może wywołać zaczerwienienie strefy policzkowej.</p>
                </article>

                <article class="card">
                    <p class="badge badge--warning">Konflikt z rutyną</p>
                    <h3 class="section-title">Rozdziel produkty</h3>
                    <p class="muted">Stosujesz obecnie Geek &amp; Gorgeous C-Glow (Kwas L-askorbinowy 15%). Niacynamid przenieś na wieczór.</p>
                </article>

                <article class="card">
                    <p class="badge badge--success">Składniki dobroczynne</p>
                    <ul class="step-list">
                        <li><strong>Zinc PCA:</strong> Reguluje wydzielanie sebum i działa antybakteryjnie.</li>
                        <li><strong>Pentylene Glycol:</strong> Naturalny humektant wiążący wodę w naskórku.</li>
                        <li><strong>Tamarindus Indica Seed Gum:</strong> Roślinny odpowiednik kwasu hialuronowego.</li>
                    </ul>
                </article>
            </section>
        </div>
    </main>
</div>
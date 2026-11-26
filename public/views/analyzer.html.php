<nav aria-label="Nawigacja główna">
    <a href="/">SkinHarmony</a>
    <ul>
        <li><a href="/">Panel główny</a></li>
        <li><a href="/quiz">Ankieta i profil skóry</a></li>
        <li><a href="/products">Wirtualna półka</a></li>
        <li><a href="/routine">Rutyna pielęgnacyjna</a></li>
        <li><a href="/analyzer" aria-current="page">Analiza składu INCI</a></li>
    </ul>
</nav>

<main>
    <header>
        <p>Tryb zakupowy &bull; Weryfikacja formuły na żywo</p>
        <h1>Analiza składu INCI</h1>
        <p>Sprawdź kosmetyk przed zakupem w drogerii lub online i dopasuj go do swojego profilu cery.</p>
    </header>

    <section aria-labelledby="inci-form-heading">
        <h2 id="inci-form-heading">Wklej skład produktu</h2>
        <form action="/analyzer" method="post">
            <label for="product-name">Nazwa produktu:</label>
            <input type="text" id="product-name" name="product_name" value="The Ordinary - Niacinamide 10% + Zinc 1%">

            <label for="inci-list">Pełna formuła INCI:</label>
            <textarea id="inci-list" name="inci" rows="4">Aqua (Water), Niacinamide, Pentylene Glycol, Zinc PCA, Dimethyl Isosorbide, Tamarindus Indica Seed Gum, Xanthan Gum, Isoceteth-20, Ethoxydiglycol, Phenoxyethanol, Chlorphenesin.</textarea>

            <button type="submit">Analizuj skład INCI</button>
        </form>
    </section>

    <section aria-labelledby="analysis-result-heading">
        <h2 id="analysis-result-heading">Wynik analizy: Wymaga ostrożności dla Twojej cery</h2>

        <article>
            <h3>Ostrzeżenie: Twój profil skóry</h3>
            <p><strong>Wysokie stężenie Niacynamidu (10%)</strong> – Twój limit w profilu to &le;5%. Może wywołać zaczerwienienie strefy policzkowej.</p>
        </article>

        <article>
            <h3>Konflikt z Twoją rutyną</h3>
            <p><strong>Konflikt z poranną rutyną:</strong> Stosujesz obecnie Geek &amp; Gorgeous C-Glow (Kwas L-askorbinowy 15%). Rozdziel produkty – niacynamid przenieś na wieczór.</p>
        </article>

        <article>
            <h3>Rozpoznane składniki dobroczynne</h3>
            <ul>
                <li><strong>Zinc PCA (Cynk PCA):</strong> Reguluje wydzielanie sebum i działa antybakteryjnie.</li>
                <li><strong>Pentylene Glycol:</strong> Naturalny humektant wiążący wodę w naskórku.</li>
                <li><strong>Tamarindus Indica Seed Gum:</strong> Roślinny odpowiednik kwasu hialuronowego o działaniu wygładzającym.</li>
            </ul>
        </article>
    </section>
</main>
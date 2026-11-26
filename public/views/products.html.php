<div class="app-shell">
    <nav class="sidebar" aria-label="Nawigacja główna">
        <a href="/" class="brand">SkinHarmony</a>
        <ul class="nav-list">
            <li><a href="/" class="nav-link">Panel główny</a></li>
            <li><a href="/quiz" class="nav-link">Ankieta i profil skóry</a></li>
            <li><a href="/products" class="nav-link" aria-current="page">Wirtualna półka</a></li>
            <li><a href="/routine" class="nav-link">Rutyna pielęgnacyjna</a></li>
            <li><a href="/analyzer" class="nav-link">Analiza składu INCI</a></li>
        </ul>
    </nav>

    <main class="page">
        <header class="hero card">
            <div>
                <p class="eyebrow">Zarządzanie kosmetykami</p>
                <h1>Moja wirtualna półka</h1>
                <p class="muted">18 aktywnych kosmetyków w użyciu &bull; 4 kategorie aktywne</p>
            </div>
            <aside class="score-box" aria-label="Ostrzeżenie PAO">
                <div>
                    <p class="badge badge--warning">Alerty PAO</p>
                    <p class="muted">2 produkty wymagają pilnego zużycia w ciągu 30 dni.</p>
                </div>
            </aside>
        </header>

        <section class="card" aria-label="Wyszukiwanie i filtrowanie">
            <form action="/products" method="get" class="filter-bar">
                <div class="field">
                    <label for="search-product">Szukaj wg nazwy, marki lub składnika INCI:</label>
                    <input type="search" id="search-product" name="q" class="input" placeholder="np. CeraVe, Witamina C...">
                </div>

                <div class="field">
                    <label for="sort-product">Sortuj:</label>
                    <select id="sort-product" name="sort" class="input">
                        <option value="pao_asc">Najkrótsze PAO (termin ważności)</option>
                        <option value="name_asc">Nazwa A-Z</option>
                    </select>
                </div>

                <button type="submit" class="btn">Filtruj</button>
            </form>
        </section>

        <section aria-labelledby="shelf-list-heading">
            <h2 id="shelf-list-heading" class="section-title">Kosmetyki na półce</h2>

            <div class="products-grid">
                <article class="card product-card">
                    <p class="badge badge--warning">Serum antyoksydacyjne &bull; Alert PAO</p>
                    <h3>Geek &amp; Gorgeous – C-Glow 15% Vitamin C</h3>
                    <p class="muted">Otwarto: 14.10.2023 &bull; Pozostało: <strong>12 dni</strong> (87% PAO)</p>
                    <a href="/products/1" class="btn btn--secondary">Zobacz szczegóły</a>
                </article>

                <article class="card product-card">
                    <p class="badge badge--success">Oczyszczanie &bull; Świeży</p>
                    <h3>CeraVe – Nawilżająca Emulsja do Mycia</h3>
                    <p class="muted">Otwarto: 02.01.2024 &bull; Pozostało: 10 miesięcy (16% PAO)</p>
                    <a href="/products/2" class="btn btn--secondary">Zobacz szczegóły</a>
                </article>

                <article class="card product-card">
                    <p class="badge">Krem na noc &bull; Stabilny</p>
                    <h3>Purito – Dermide Cica Barrier Sleeping Pack</h3>
                    <p class="muted">Otwarto: 15.11.2023 &bull; Pozostało: 4 miesiące (33% PAO)</p>
                    <a href="/products/3" class="btn btn--secondary">Zobacz szczegóły</a>
                </article>

                <article class="card product-card">
                    <p class="badge badge--success">Ochrona SPF &bull; Aktywny</p>
                    <h3>Beauty of Joseon – Relief Sun: Rice + Probiotics SPF50+</h3>
                    <p class="muted">Otwarto: 10.12.2023 &bull; Pozostało: 5 miesięcy (58% PAO)</p>
                    <a href="/products/4" class="btn btn--secondary">Zobacz szczegóły</a>
                </article>
            </div>
        </section>
    </main>
</div>
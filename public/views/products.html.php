<nav aria-label="Nawigacja główna">
    <a href="/">SkinHarmony</a>
    <ul>
        <li><a href="/">Panel główny</a></li>
        <li><a href="/quiz">Ankieta i profil skóry</a></li>
        <li><a href="/products" aria-current="page">Wirtualna półka</a></li>
        <li><a href="/routine">Rutyna pielęgnacyjna</a></li>
        <li><a href="/analyzer">Analiza składu INCI</a></li>
    </ul>
</nav>

<main>
    <header>
        <h1>Moja wirtualna półka</h1>
        <p>18 aktywnych kosmetyków w użyciu &bull; 4 kategorie aktywne</p>
        <aside aria-label="Ostrzeżenie PAO">
            <p><strong>Alerty PAO:</strong> 2 produkty wymagają pilnego zużycia w ciągu 30 dni.</p>
        </aside>
    </header>

    <section aria-label="Wyszukiwanie i filtrowanie">
        <form action="/products" method="get">
            <label for="search-product">Szukaj wg nazwy, marki lub składnika INCI:</label>
            <input type="search" id="search-product" name="q" placeholder="np. CeraVe, Witamina C...">

            <label for="sort-product">Sortuj:</label>
            <select id="sort-product" name="sort">
                <option value="pao_asc">Najkrótsze PAO (termin ważności)</option>
                <option value="name_asc">Nazwa A-Z</option>
            </select>

            <button type="submit">Filtruj</button>
        </form>
    </section>

    <section aria-labelledby="shelf-list-heading">
        <h2 id="shelf-list-heading">Kosmetyki na półce</h2>

        <article>
            <p>Serum antyoksydacyjne &bull; <strong>Alert PAO</strong></p>
            <h3>Geek &amp; Gorgeous – C-Glow 15% Vitamin C</h3>
            <p>Otwarto: 14.10.2023 &bull; Pozostało: <strong>12 dni</strong> (87% PAO)</p>
            <a href="/products/1">Zobacz szczegóły</a>
        </article>

        <article>
            <p>Oczyszczanie &bull; Świeży</p>
            <h3>CeraVe – Nawilżająca Emulsja do Mycia</h3>
            <p>Otwarto: 02.01.2024 &bull; Pozostało: 10 miesięcy (16% PAO)</p>
            <a href="/products/2">Zobacz szczegóły</a>
        </article>

        <article>
            <p>Krem na noc &bull; Stabilny</p>
            <h3>Purito – Dermide Cica Barrier Sleeping Pack</h3>
            <p>Otwarto: 15.11.2023 &bull; Pozostało: 4 miesiące (33% PAO)</p>
            <a href="/products/3">Zobacz szczegóły</a>
        </article>

        <article>
            <p>Ochrona SPF &bull; Aktywny</p>
            <h3>Beauty of Joseon – Relief Sun: Rice + Probiotics SPF50+</h3>
            <p>Otwarto: 10.12.2023 &bull; Pozostało: 5 miesięcy (58% PAO)</p>
            <a href="/products/4">Zobacz szczegóły</a>
        </article>
    </section>
</main>
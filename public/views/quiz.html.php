<nav aria-label="Nawigacja główna">
    <a href="/">SkinHarmony</a>
    <ul>
        <li><a href="/">Panel główny</a></li>
        <li><a href="/quiz" aria-current="page">Ankieta i profil skóry</a></li>
        <li><a href="/products">Wirtualna półka</a></li>
        <li><a href="/routine">Rutyna pielęgnacyjna</a></li>
        <li><a href="/analyzer">Analiza składu INCI</a></li>
    </ul>
</nav>

<main>
    <header>
        <p>Krok 2 z 5</p>
        <h1>Poznajmy Twoją skórę</h1>
        <p>Precyzyjna deklaracja pozwala wyeliminować substancje komedogenne i potencjalne alergeny kontaktowe.</p>
    </header>

    <form action="/quiz" method="post">
        <fieldset>
            <legend>1. Jaki masz typ skóry?</legend>
            <label><input type="radio" name="skin_type" value="mieszana" checked> Cera mieszana</label>
            <label><input type="radio" name="skin_type" value="sucha"> Cera sucha</label>
            <label><input type="radio" name="skin_type" value="tlusta"> Cera tłusta</label>
            <label><input type="radio" name="skin_type" value="normalna"> Cera normalna</label>
            <label><input type="radio" name="skin_type" value="reaktywna"> Nie mam pewności / Skóra reaktywna</label>
        </fieldset>

        <fieldset>
            <legend>2. Główne wyzwania skóry (wybierz do 3)</legend>
            <label><input type="checkbox" name="challenges[]" value="przesuszenia" checked> Przesuszenia i ściągnięcie</label>
            <label><input type="checkbox" name="challenges[]" value="niedoskonalosci"> Niedoskonałości i wypryski</label>
            <label><input type="checkbox" name="challenges[]" value="zaskorniki"> Zaskórniki otwarte / zamknięte</label>
            <label><input type="checkbox" name="challenges[]" value="zaczerwienienia" checked> Zaczerwienienia / Naczynka</label>
            <label><input type="checkbox" name="challenges[]" value="utrata_jedrnosci"> Utrata jędrności</label>
            <label><input type="checkbox" name="challenges[]" value="przebarwienia"> Przebarwienia posłoneczne</label>
        </fieldset>

        <fieldset>
            <legend>3. Cele pielęgnacyjne</legend>
            <label><input type="checkbox" name="goals[]" value="bariera" checked> Odbudowa bariery hydrolipidowej</label>
            <label><input type="checkbox" name="goals[]" value="koloryt"> Wyrównanie kolorytu i blask</label>
            <label><input type="checkbox" name="goals[]" value="nawilzenie"> Głębokie nawilżenie</label>
        </fieldset>

        <fieldset>
            <legend>4. Składniki i alergeny do unikania</legend>
            <label for="avoid-ingredients">Wpisz składniki INCI (oddzielone przecinkiem):</label>
            <input
                type="text"
                id="avoid-ingredients"
                name="avoid_ingredients"
                value="Niacynamid >5%, Parfum, Paraffinum Liquidum"
            >
        </fieldset>

        <button type="submit">Zapisz profil skóry</button>
    </form>
</main>
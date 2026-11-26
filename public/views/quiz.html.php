<div class="app-shell">
    <nav class="sidebar" aria-label="Nawigacja główna">
        <a href="/" class="brand">SkinHarmony</a>
        <ul class="nav-list">
            <li><a href="/" class="nav-link">Panel główny</a></li>
            <li><a href="/quiz" class="nav-link" aria-current="page">Ankieta i profil skóry</a></li>
            <li><a href="/products" class="nav-link">Wirtualna półka</a></li>
            <li><a href="/routine" class="nav-link">Rutyna pielęgnacyjna</a></li>
            <li><a href="/analyzer" class="nav-link">Analiza składu INCI</a></li>
        </ul>
    </nav>

    <main class="page">
        <header class="card">
            <p class="eyebrow">Krok 2 z 5</p>
            <h1>Poznajmy Twoją skórę</h1>
            <p class="muted">Precyzyjna deklaracja pozwala wyeliminować substancje komedogenne i potencjalne alergeny kontaktowe.</p>
        </header>

        <form action="/quiz" method="post" class="form-stack">
            <fieldset class="card fieldset-card">
                <legend class="section-title">1. Jaki masz typ skóry?</legend>
                <div class="option-grid">
                    <label class="option-pill"><input type="radio" name="skin_type" value="mieszana" checked> Cera mieszana</label>
                    <label class="option-pill"><input type="radio" name="skin_type" value="sucha"> Cera sucha</label>
                    <label class="option-pill"><input type="radio" name="skin_type" value="tlusta"> Cera tłusta</label>
                    <label class="option-pill"><input type="radio" name="skin_type" value="normalna"> Cera normalna</label>
                    <label class="option-pill"><input type="radio" name="skin_type" value="reaktywna"> Nie mam pewności / Skóra reaktywna</label>
                </div>
            </fieldset>

            <fieldset class="card fieldset-card">
                <legend class="section-title">2. Główne wyzwania skóry (wybierz do 3)</legend>
                <div class="option-grid">
                    <label class="option-pill"><input type="checkbox" name="challenges[]" value="przesuszenia" checked> Przesuszenia i ściągnięcie</label>
                    <label class="option-pill"><input type="checkbox" name="challenges[]" value="niedoskonalosci"> Niedoskonałości i wypryski</label>
                    <label class="option-pill"><input type="checkbox" name="challenges[]" value="zaskorniki"> Zaskórniki otwarte / zamknięte</label>
                    <label class="option-pill"><input type="checkbox" name="challenges[]" value="zaczerwienienia" checked> Zaczerwienienia / Naczynka</label>
                    <label class="option-pill"><input type="checkbox" name="challenges[]" value="utrata_jedrnosci"> Utrata jędrności</label>
                    <label class="option-pill"><input type="checkbox" name="challenges[]" value="przebarwienia"> Przebarwienia posłoneczne</label>
                </div>
            </fieldset>

            <fieldset class="card fieldset-card">
                <legend class="section-title">3. Cele pielęgnacyjne</legend>
                <div class="option-grid">
                    <label class="option-pill"><input type="checkbox" name="goals[]" value="bariera" checked> Odbudowa bariery hydrolipidowej</label>
                    <label class="option-pill"><input type="checkbox" name="goals[]" value="koloryt"> Wyrównanie kolorytu i blask</label>
                    <label class="option-pill"><input type="checkbox" name="goals[]" value="nawilzenie"> Głębokie nawilżenie</label>
                </div>
            </fieldset>

            <fieldset class="card fieldset-card">
                <legend class="section-title">4. Składniki i alergeny do unikania</legend>
                <div class="field">
                    <label for="avoid-ingredients">Wpisz składniki INCI (oddzielone przecinkiem):</label>
                    <input
                        type="text"
                        id="avoid-ingredients"
                        name="avoid_ingredients"
                        class="input"
                        value="Niacynamid >5%, Parfum, Paraffinum Liquidum"
                    >
                </div>
            </fieldset>

            <div class="actions">
                <button type="submit" class="btn">Zapisz profil skóry</button>
            </div>
        </form>
    </main>
</div>
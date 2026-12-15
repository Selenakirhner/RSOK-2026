<?php
require_once __DIR__ . '/layout.php';

prikaziZaglavlje('Kontakt');
?>

<section class="kontakt-sekcija">
    <div class="kontakt-levo">
        <h2>Kontaktirajte nas</h2>
        <p>Imate pitanje, predlog ili želite da zakažete termin telefonom? Slobodno nas kontaktirajte, tu smo za vas.</p>
        
        <ul class="kontakt-lista">
            <li><strong>Adresa:</strong> <span>Pančevačka 83, Zrenjanin</span></li>
            <li><strong>Telefon:</strong> <span>+381 21 123 4567</span></li>
            <li><strong>Email:</strong> <span>kontakt@salonlepote.rs</span></li>
            <li><strong>Radno vreme:</strong> <span>Pon - Sub: 09:00 - 20:00</span></li>
        </ul>
    </div>

    <div class="kontakt-desno">
        <img src="assets/salon2.jpg" alt="Kontaktirajte nas" class="kontakt-slika-mala">
        
        <h3>Pošaljite nam poruku</h3>
        <form data-validate data-demo novalidate>
            <div class="polje">
                <label for="k-ime">Ime i prezime</label>
                <input type="text" id="k-ime" name="ime" placeholder="Vaše ime" required>
            </div>
            <div class="polje">
                <label for="k-email">Email adresa</label>
                <input type="email" id="k-email" name="email" placeholder="Vaš email" required>
            </div>
            <div class="polje">
                <label for="k-poruka">Poruka</label>
                <textarea id="k-poruka" name="poruka" rows="3" required></textarea>
            </div>
            <button type="submit" class="dugme dugme-pun">Pošalji poruku</button>
        </form>
    </div>
</section>

<?php prikaziPodnozje(); ?>
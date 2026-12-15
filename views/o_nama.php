<?php
require_once __DIR__ . '/layout.php';

prikaziZaglavlje('O nama');
?>

<section class="o-nama">
    <div class="o-nama-tekst">
        <h2>Naša priča</h2>
        <p>Dobrodošli u <strong>Salon Lepote</strong>, mesto gde se lepota susreće sa vrhunskom uslugom. Naš salon je osmišljen kao oaza mira i luksuza, gde svaki klijent može da se opusti i prepusti brizi naših stručnjaka.</p>
        <p>Sa preko 10 godina iskustva u industriji lepote, naš tim čine vrhunski frizeri, kozmetičari i manikirci koji neprestano prate najnovije svetske trendove i tehnike.</p>
        <p>Naša misija je jednostavna: da istaknemo vašu prirodnu lepotu i podignemo vam samopouzdanje. Svaki tretman je prilagođen isključivo vama i vašim željama.</p>
    </div>
    <div class="o-nama-slika">
        <img src="assets/salon1.jpg" alt="Naš salon">
    </div>
</section>

<section class="uvod uvod-centar">
    <h2>Zašto izabrati baš nas?</h2>
</section>

<div class="prednosti-mreza">
    <div class="forma-kartica kartica-prednost">
        <h3>Vrhunski proizvodi</h3>
        <p>Koristimo isključivo premium brendove kozmetike i preparata za negu kose i tela.</p>
    </div>
    <div class="forma-kartica kartica-prednost">
        <h3>Stručan tim</h3>
        <p>Naši zaposleni su sertifikovani profesionalci sa dugogodišnjim iskustvom.</p>
    </div>
    <div class="forma-kartica kartica-prednost">
        <h3>Individualan pristup</h3>
        <p>Svakom klijentu pristupamo sa pažnjom, slušamo vaše želje i savetujemo vas.</p>
    </div>
</div>

<?php prikaziPodnozje(); ?>
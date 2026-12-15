<?php
require_once __DIR__ . '/layout.php';

prikaziZaglavlje('Registracija', $greska ?? '');
?>

<section class="forma-kartica">
    <h1>Registracija</h1>

    <form method="POST" action="index.php?action=register" data-validate novalidate>
        <div class="polje">
            <label for="ime">Ime i prezime</label>
            <input type="text" id="ime" name="ime" autocomplete="name"
                   value="<?= e($_POST['ime'] ?? '') ?>" required>
        </div>

        <div class="polje">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" autocomplete="email"
                   value="<?= e($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="polje">
            <label for="lozinka">Lozinka</label>
            <input type="password" id="lozinka" name="lozinka" autocomplete="new-password"
                   minlength="6" data-poruka-min="Lozinka mora imati najmanje 6 karaktera." required>
            <small>Najmanje 6 karaktera.</small>
        </div>

        <button type="submit" class="dugme dugme-pun">Napravi nalog</button>
    </form>

    <p class="forma-nota">Već imate nalog? <a href="index.php?action=login">Prijavite se</a></p>
</section>

<?php prikaziPodnozje(); ?>

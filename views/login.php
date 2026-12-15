<?php
require_once __DIR__ . '/layout.php';

$uspeh = isset($_GET['registrovan']) ? 'Nalog je napravljen. Sada se možete prijaviti.' : '';

prikaziZaglavlje('Prijava', $greska ?? '', $uspeh);
?>

<section class="forma-kartica">
    <h1>Prijava</h1>

    <form method="POST" action="index.php?action=login" data-validate novalidate>
        <div class="polje">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" autocomplete="email"
                   value="<?= e($_POST['email'] ?? '') ?>" required>
        </div>

        <div class="polje">
            <label for="lozinka">Lozinka</label>
            <input type="password" id="lozinka" name="lozinka" autocomplete="current-password" required>
        </div>

        <button type="submit" class="dugme dugme-pun">Prijavi se</button>
    </form>

    <p class="forma-nota">Nemate nalog? <a href="index.php?action=register">Registrujte se</a></p>
</section>

<?php prikaziPodnozje(); ?>

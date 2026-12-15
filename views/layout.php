<?php

if (!function_exists('e')) {
    function e($tekst)
    {
        return htmlspecialchars((string) $tekst, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('prikaziZaglavlje')) {
    function prikaziZaglavlje($naslov = 'Salon lepote', $greska = '', $uspeh = '')
    {
        $ulogovan = isset($_SESSION['user_id']);
        $jeAdmin = $ulogovan && ($_SESSION['rola'] ?? '') === 'admin';
        $trenutna = $_GET['action'] ?? 'home';

        $aktivan = function ($akcija) use ($trenutna) {
            return $trenutna === $akcija ? ' class="aktivan" aria-current="page"' : '';
        };
        ?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($naslov) ?> | Salon lepote</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js" defer></script>
</head>
<body>
    <header class="zaglavlje">
        <div class="kontejner zaglavlje-red">
            <a class="logo" href="index.php">Salon <span>Lepote</span></a>

            <nav class="meni" aria-label="Glavni meni">
                <?php if ($jeAdmin): ?>
                    <a href="index.php?action=admin_termini"<?= $aktivan('admin_termini') ?>>Termini</a>
                    <a href="index.php?action=admin_usluge"<?= $aktivan('admin_usluge') ?>>Usluge</a>
                <?php else: ?>
                    <a href="index.php"<?= $aktivan('home') ?>>Usluge</a>
                    <a href="index.php?action=o_nama"<?= $aktivan('o_nama') ?>>O nama</a>
                    <a href="index.php?action=kontakt"<?= $aktivan('kontakt') ?>>Kontakt</a>
                    <?php if ($ulogovan): ?>
                        <a href="index.php?action=moji_termini"<?= $aktivan('moji_termini') ?>>Moji termini</a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>

            <div class="nalog">
                <?php if ($ulogovan): ?>
                    <span class="nalog-ime"><?= e($_SESSION['ime'] ?? '') ?></span>
                    <a class="dugme dugme-obrub dugme-malo" href="index.php?action=logout">Odjavi se</a>
                <?php else: ?>
                    <a href="index.php?action=login"<?= $aktivan('login') ?>>Prijava</a>
                    <a class="dugme dugme-malo" href="index.php?action=register">Registracija</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="kontejner glavni">
        <?php if ($uspeh !== ''): ?>
            <div class="poruka poruka-uspeh" role="status"><?= e($uspeh) ?></div>
        <?php endif; ?>
        <?php if ($greska !== ''): ?>
            <div class="poruka poruka-greska" role="alert"><?= e($greska) ?></div>
        <?php endif; ?>
<?php
    }
}

if (!function_exists('prikaziPodnozje')) {
    function prikaziPodnozje()
    {
        ?>
    </main>

    <footer class="podnozje">
        <div class="kontejner podnozje-red">
            <strong>Salon Lepote</strong>
            <span>Radno vreme: pon–sub, 09:00–20:00</span>
            <span>&copy; <?= date('Y') ?> Salon Lepote</span>
        </div>
    </footer>
</body>
</html>
<?php
    }

}

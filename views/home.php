<?php

require_once __DIR__ . '/layout.php';

$usluge = $db->query("SELECT id, naziv, cena, trajanje_minuta FROM usluge ORDER BY naziv")->fetchAll();
$radnici = $db->query("SELECT * FROM radnici ORDER BY ime")->fetchAll();

prikaziZaglavlje('Dobrodošli');
?>

<section class="hero">
    <div class="hero-sadrzaj">
        <h1>Vaša lepota je naša strast</h1>
        <p>Prepustite se vrhunskim tretmanima u salonu Lepote. Zakažite svoj termin već danas.</p>
        <a href="index.php?action=zakazi" class="dugme dugme-hero">Zakaži termin</a>
    </div>
</section>

<section class="o-nama">
    <div class="o-nama-tekst">
        <h2>Dobrodošli u Salon Lepote</h2>
        <p>Vaše novo omiljeno mesto za opuštanje.</p>
    </div>
    <div class="o-nama-slika">
        <img src="assets/salon1.jpg" alt="Enterijer salona lepote">
    </div>
</section>

<section class="usluge-sekcija">
    <div class="uvod">
        <h2>Naše Usluge</h2>
        <p>Izaberite uslugu i zakažite termin kod nekog od naših radnika.</p>
    </div>

    <?php if (empty($usluge)): ?>
        <p class="prazno">Trenutno nema dostupnih usluga. Pokušajte ponovo kasnije.</p>
    <?php else: ?>
        <ul class="cenovnik">
            <?php foreach ($usluge as $u): ?>
                <li class="stavka">
                    <div class="stavka-info">
                        <h3><?= e($u['naziv']) ?></h3>
                        <span class="trajanje"><?= (int) $u['trajanje_minuta'] ?> min</span>
                    </div>
                    <span class="cena"><?= number_format((float) $u['cena'], 0, ',', '.') ?> RSD</span>
                    <a class="dugme dugme-malo" href="index.php?action=zakazi&amp;usluga=<?= (int) $u['id'] ?>">Zakaži</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<section class="radnici-sekcija">
    <div class="uvod">
        <h2>Naši Radnici</h2>
        <p>Upoznajte stručni tim koji će se pobrinuti za vašu lepotu.</p>
    </div>

    <?php if (empty($radnici)): ?>
        <p class="prazno">Trenutno nema dostupnih radnika.</p>
    <?php else: ?>
        <div class="radnici-lista">
            <?php foreach ($radnici as $r):
                $nazivSlike = !empty($r['slika']) ? $r['slika'] : 'radnik-' . (int) $r['id'] . '.jpg';
                $imaSliku = is_file(__DIR__ . '/../public/assets/' . basename($nazivSlike));
                $inicijali = mb_strtoupper(mb_substr($r['ime'], 0, 1) . mb_substr($r['prezime'], 0, 1));
            ?>
                <div class="radnik">
                    <?php if ($imaSliku): ?>
                        <img src="assets/<?= e(basename($nazivSlike)) ?>" alt="<?= e($r['ime'] . ' ' . $r['prezime']) ?>" class="radnik-slika">
                    <?php else: ?>
                        <div class="radnik-slika radnik-inicijali" aria-hidden="true"><?= e($inicijali) ?></div>
                    <?php endif; ?>
                    <div class="radnik-info">
                        <h3><?= e($r['ime']) ?> <?= e($r['prezime']) ?></h3>
                        <p><?= e($r['specijalnost']) ?></p>
                        <?php if (!empty($r['opis'])): ?>
                            <p><?= e($r['opis']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php prikaziPodnozje(); ?>

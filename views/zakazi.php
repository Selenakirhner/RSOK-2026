<?php

require_once __DIR__ . '/layout.php';

prikaziZaglavlje('Zakazivanje termina', $greska ?? '');
?>

<section class="forma-kartica forma-siroka">
    <h1>Zakažite termin</h1>

    <form method="POST" action="index.php?action=zakazi" data-validate novalidate>
        <div class="polje">
            <label for="usluga_id">Usluga</label>
            <select id="usluga_id" name="usluga_id" required>
                <option value="">Izaberite uslugu</option>
                <?php foreach ($usluge as $u): ?>
                    <option value="<?= (int) $u['id'] ?>" <?= (string) $izabrano['usluga_id'] === (string) $u['id'] ? 'selected' : '' ?>>
                        <?= e($u['naziv']) ?> (<?= (int) $u['trajanje_minuta'] ?> min, <?= number_format((float) $u['cena'], 0, ',', '.') ?> RSD)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="polje">
            <label for="radnik_id">Radnik</label>
            <select id="radnik_id" name="radnik_id" required>
                <option value="">Izaberite radnika</option>
                <?php foreach ($radnici as $r): ?>
                    <option value="<?= (int) $r['id'] ?>" <?= (string) $izabrano['radnik_id'] === (string) $r['id'] ? 'selected' : '' ?>>
                        <?= e($r['ime'] . ' ' . $r['prezime']) ?><?= $r['specijalnost'] ? ' (' . e($r['specijalnost']) . ')' : '' ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="polja-red">
            <div class="polje">
                <label for="datum">Datum</label>
                <input type="date" id="datum" name="datum" min="<?= date('Y-m-d') ?>"
                       value="<?= e($izabrano['datum']) ?>" data-bez-nedelje required>
                <small>Salon ne radi nedeljom.</small>
            </div>

            <div class="polje">
                <label for="vreme">Vreme</label>
                <input type="time" id="vreme" name="vreme" min="09:00" max="19:30" step="900"
                       value="<?= e($izabrano['vreme']) ?>" required>
            </div>
        </div>

        <button type="submit" class="dugme dugme-pun">Zakaži termin</button>
    </form>
</section>

<?php prikaziPodnozje(); ?>

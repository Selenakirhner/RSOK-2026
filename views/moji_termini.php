<?php

require_once __DIR__ . '/layout.php';

$nazivi = ['zakazano' => 'Zakazano', 'zavrseno' => 'Završeno', 'otkazano' => 'Otkazano'];

prikaziZaglavlje('Moji termini', '', $uspeh ?? '');
?>

<section class="uvod">
    <h1>Moji termini</h1>
</section>

<?php if (empty($termini)): ?>
    <div class="prazno">
        <p>Još nemate zakazanih termina.</p>
        <a class="dugme" href="index.php?action=zakazi">Zakažite prvi termin</a>
    </div>
<?php else: ?>
    <div class="tabela-omot">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Usluga</th>
                    <th>Radnik</th>
                    <th>Datum</th>
                    <th>Vreme</th>
                    <th>Status</th>
                    <th>Akcija</th> 
                </tr>
            </thead>
            <tbody>
                <?php foreach ($termini as $t): ?>
                    <?php $vreme = strtotime($t['datum_vreme']); ?>
                    <tr>
                        <td><?= e($t['usluga']) ?></td>
                        <td><?= e($t['radnik']) ?></td>
                        <td><?= date('d.m.Y.', $vreme) ?></td>
                        <td><?= date('H:i', $vreme) ?></td>
                        <td><span class="status status-<?= e($t['status']) ?>"><?= e($nazivi[$t['status']] ?? $t['status']) ?></span></td>
                        <td>
                            <!-- Tamara (dodati da korisnik moze da otkaze isto termin
                             ali uslov da bude da mora dan ranije da otkaze termin, a ne da moze da otkaze 
                             i na dan zakazanog termina)-->
                            <?php if ($t['status'] === 'zakazano'): ?>
                                <a href="index.php?action=otkazi_termin&id=<?= (int) $t['id'] ?>" 
                                   class="dugme dugme-opasno dugme-malo"
                                   data-confirm="Da li ste sigurni da želite da otkažete termin?">
                                    Otkaži
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php prikaziPodnozje(); ?>

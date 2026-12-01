<?php $this->layout('layout', ['titolo' => $titolo]); ?>
<form class="ricerca" method="get" action="persone.php" role="search">
    <input type="search" name="q" value="<?= $this->e($q) ?>" placeholder="Cerca per nome o cognome"
           aria-label="Cerca per nome o cognome">
    <button type="submit">Cerca</button>
</form>
<?php if ($q !== ''): ?>
    <p><a href="persone.php">Mostra tutti</a></p>
<?php endif ?>

<?php if (!$persone): ?>
    <p>Nessuna persona trovata. Prova con una parte del nome o del cognome.</p>
<?php else: ?>
    <ul class="elenco">
        <?php foreach ($persone as $id => $p): ?>
            <?php
            $anni = implode(' – ', array_filter([substr((string) $p['data_nascita'], 0, 4), substr((string) $p['data_morte'], 0, 4)]));
            $luogo = implode(', ', array_filter([$p['indirizzo_pietra'], $p['comune']]));
            ?>
            <li>
                <a href="scheda.php?id=<?= (int) $id ?>">
                    <?= $this->insert('pietra', ['p' => $p]) ?>
                    <span class="didascalia">
                        <strong><?= $this->e($p['nome'] . ' ' . $p['cognome']) ?></strong>
                        <?php if ($anni): ?>
                            <span><?= $this->e($anni) ?></span>
                        <?php endif ?>
                        <?php if ($luogo): ?>
                            <span class="luogo"><?= $this->e($luogo) ?></span>
                        <?php endif ?>
                    </span>
                </a>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>

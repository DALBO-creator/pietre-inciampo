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
    <ul class="selciato">
        <?php foreach ($persone as $id => $p): ?>
            <li>
                <a href="scheda.php?id=<?= (int) $id ?>">
                    <?= $this->insert('pietra', ['p' => $p]) ?>
                    <?php if ($p['comune']): ?>
                        <span class="luogo"><?= $this->e($p['comune']) ?></span>
                    <?php endif ?>
                </a>
            </li>
        <?php endforeach ?>
    </ul>
<?php endif ?>

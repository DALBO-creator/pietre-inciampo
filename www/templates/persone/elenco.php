<?php $this->layout('layout', ['title' => 'Persone']) ?>

<h1>Persone</h1>

<form class="ricerca" method="get" action="<?= $this->url('/persone') ?>">
    <label for="q">Cerca per nome o cognome</label>
    <input type="search" id="q" name="q" value="<?= $this->e($q) ?>">
    <button type="submit">Cerca</button>
    <?php if ($q !== ''): ?>
        <a href="<?= $this->url('/persone') ?>">Mostra tutti</a>
    <?php endif ?>
</form>

<?php if (!$persone): ?>
    <p>Nessuna persona trovata<?= $q !== '' ? ' per «' . $this->e($q) . '»' : '' ?>.</p>
<?php else: ?>
    <?php $lettera = null ?>
    <?php foreach ($persone as $p): ?>
        <?php $iniziale = mb_strtoupper(mb_substr($p['cognome'], 0, 1)) ?>
        <?php if ($iniziale !== $lettera): ?>
            <?php if ($lettera !== null): ?></ul><?php endif ?>
            <h2 class="lettera"><?= $this->e($iniziale) ?></h2>
            <ul class="elenco-persone">
            <?php $lettera = $iniziale ?>
        <?php endif ?>
        <li>
            <a href="<?= $this->url('/persone/' . $p['id']) ?>">
                <?= $this->e($p['cognome'] . ' ' . $p['nome']) ?>
            </a>
            <?php if ($p['comune']): ?>
                <span class="nota">· <?= $this->e($p['comune']) ?></span>
            <?php endif ?>
        </li>
    <?php endforeach ?>
    </ul>
<?php endif ?>

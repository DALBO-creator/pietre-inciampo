<?php
$nomeCompleto = $persona['nome'] . ' ' . $persona['cognome'];
$this->layout('layout', ['title' => $nomeCompleto]);

$data = fn(?string $d) => $d ? date('d/m/Y', strtotime($d)) : null;
$nascita = array_filter([$persona['luogo_nascita'], $data($persona['data_nascita'])]);
$morte = array_filter([$persona['luogo_morte'], $data($persona['data_morte'])]);
?>

<p><a href="<?= $this->url('/persone') ?>">&larr; Torna all'elenco</a></p>

<h1><?= $this->e($nomeCompleto) ?></h1>

<dl class="scheda">
    <?php if ($nascita): ?>
        <dt><?= $persona['sesso'] === 'F' ? 'Nata' : 'Nato' ?></dt>
        <dd><?= $this->e(implode(', ', $nascita)) ?></dd>
    <?php endif ?>
    <?php if ($morte): ?>
        <dt><?= $persona['sesso'] === 'F' ? 'Morta' : 'Morto' ?></dt>
        <dd><?= $this->e(implode(', ', $morte)) ?></dd>
    <?php endif ?>
    <?php if ($persona['indirizzo_pietra'] || $persona['comune']): ?>
        <dt>Pietra d'inciampo</dt>
        <dd><?= $this->e(implode(', ', array_filter([$persona['indirizzo_pietra'], $persona['comune']]))) ?></dd>
    <?php endif ?>
</dl>

<?php if ($persona['biografia']): ?>
    <h2>Biografia</h2>
    <p><?= nl2br($this->e($persona['biografia'])) ?></p>
<?php endif ?>

<?php if ($punti): ?>
    <h2>Dove si trova la pietra</h2>
    <?= $this->insert('partials/mappa', ['punti' => $punti]) ?>
<?php endif ?>

<?php if ($persona['url_fonte']): ?>
    <p class="fonte">
        Fonte: <a href="<?= $this->e($persona['url_fonte']) ?>" target="_blank" rel="noopener">scheda completa</a>
    </p>
<?php endif ?>

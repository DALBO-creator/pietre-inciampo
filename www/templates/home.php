<?php $this->layout('layout', ['title' => 'Home']) ?>

<h1>Pietre d'inciampo a Brescia</h1>
<p>
    Le pietre d'inciampo ricordano le persone deportate dai nazisti, davanti
    all'ultima casa in cui hanno vissuto liberi. Questo sito raccoglie le loro storie
    e mostra dove si trovano le pietre.
</p>
<p><a href="<?= $this->url('/persone') ?>">Vedi l'elenco delle persone</a></p>

<h2>Mappa delle pietre</h2>
<?= $this->insert('partials/mappa', ['punti' => $punti]) ?>

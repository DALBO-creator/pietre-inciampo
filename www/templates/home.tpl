<?php $this->layout('layout', ['titolo' => $titolo, 'senzaTitolo' => true]); ?>
<section class="apertura">
    <div>
        <h1>Inciampare in un nome, a Brescia</h1>
        <p>
            Le pietre d'inciampo ricordano le persone deportate dai nazisti, davanti
            all'ultima casa in cui hanno vissuto liberi. Questo sito raccoglie le loro storie
            e mostra dove si trovano le pietre.
        </p>
        <p><a class="bottone" href="persone.php">Leggi le loro storie</a></p>
    </div>
</section>

<h2>Dove sono le pietre</h2>
<?= $this->insert('mappa', ['punti' => $punti]) ?>

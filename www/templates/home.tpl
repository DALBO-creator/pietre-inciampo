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
    <?php if ($persone): ?>
        <ul class="selciato selciato-apertura">
            <?php foreach (array_slice($persone, 0, 4, true) as $id => $p): ?>
                <li>
                    <a href="scheda.php?id=<?= (int) $id ?>"><?= $this->insert('pietra', ['p' => $p]) ?></a>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</section>

<h2>Dove sono le pietre</h2>
<?= $this->insert('mappa', ['punti' => $punti]) ?>

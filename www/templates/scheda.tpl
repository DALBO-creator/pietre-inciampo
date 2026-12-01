<?php
$this->layout('layout', ['titolo' => $titolo, 'senzaTitolo' => true]);

// Di alcune date si conosce solo l'anno
$data = fn(?string $d) => $d && strlen($d) === 10 ? date('d/m/Y', strtotime($d)) : $d;
$unisci = fn(?string ...$parti) => implode(', ', array_filter($parti));
$donna = $persona['sesso'] === 'F';

$eta = null;
if (strlen((string) $persona['data_nascita']) === 10 && strlen((string) $persona['data_morte']) === 10) {
    $eta = (new DateTime($persona['data_nascita']))->diff(new DateTime($persona['data_morte']))->y . ' anni';
}
$tappe = $persona['percorso'];

// Si mostrano solo le voci compilate
$sezioni = [
    'Dati anagrafici' => array_filter([
        ($donna ? 'Nata' : 'Nato') => $unisci($persona['luogo_nascita'], $data($persona['data_nascita'])),
        'Paternità e maternità' => $persona['paternita'],
        'Professione' => $persona['professione'],
        'Residenza' => $persona['residenza'],
        ($persona['assassinato'] ? ($donna ? 'Assassinata' : 'Assassinato') : ($donna ? 'Morta' : 'Morto')) => $unisci($persona['luogo_morte'], $data($persona['data_morte'])),
        'Età alla morte' => $eta,
    ]),
    'Arresto e deportazione' => array_filter([
        'Categoria' => $persona['categoria'],
        'Arresto' => $unisci($persona['luogo_arresto'], $data($persona['data_arresto'])),
        'Matricola' => $persona['matricola'],
        'Liberazione' => $data($persona['data_liberazione']),
    ]),
];
$vociPietra = array_filter([
    'Indirizzo' => $unisci($persona['indirizzo_pietra'], $persona['comune']),
    'Posata il' => $data($persona['data_posa']),
]);
?>
<p><a href="persone.php">Tutte le persone</a></p>

<div class="scheda-pagina">
    <aside>
        <div class="pietra-scheda">
            <?= $this->insert('pietra', ['p' => $persona]) ?>
        </div>
        <?php if (!$persona['foto_pietra']): ?>
            <p class="nota">Disegno ricavato dai dati della scheda: la pietra vera può avere un testo diverso.</p>
        <?php endif ?>
    </aside>

    <article>
        <h1><?= $this->e($titolo) ?></h1>

        <?php foreach ($sezioni as $sezione => $voci): ?>
            <?php $conTappe = $sezione === 'Arresto e deportazione' && $tappe ?>
            <?php if ($voci || $conTappe): ?>
                <section>
                    <h2><?= $this->e($sezione) ?></h2>
                    <?php if ($voci): ?>
                        <dl>
                            <?php foreach ($voci as $etichetta => $valore): ?>
                                <dt><?= $this->e($etichetta) ?></dt>
                                <dd><?= $this->e($valore) ?></dd>
                            <?php endforeach ?>
                        </dl>
                    <?php endif ?>
                    <?php if ($conTappe): ?>
                        <h3>Percorso</h3>
                        <ol class="percorso">
                            <?php foreach ($tappe as $tappa): ?>
                                <li><?= $this->e($tappa) ?></li>
                            <?php endforeach ?>
                        </ol>
                    <?php endif ?>
                </section>
            <?php endif ?>
        <?php endforeach ?>

        <?php if ($persona['biografia']): ?>
            <section>
                <h2>Biografia</h2>
                <p class="biografia"><?= nl2br($this->e($persona['biografia'])) ?></p>
            </section>
        <?php endif ?>

        <section>
            <h2>La pietra</h2>
            <?php if ($vociPietra): ?>
                <dl>
                    <?php foreach ($vociPietra as $etichetta => $valore): ?>
                        <dt><?= $this->e($etichetta) ?></dt>
                        <dd><?= $this->e($valore) ?></dd>
                    <?php endforeach ?>
                </dl>
            <?php endif ?>
            <?php // La prima foto è già in cima alla pagina ?>
            <?php if (count($persona['foto_pietra']) > 1): ?>
                <?= $this->insert('galleria', ['immagini' => array_slice($persona['foto_pietra'], 1), 'alt' => 'Pietra di ' . $titolo]) ?>
            <?php elseif (!$persona['foto_pietra']): ?>
                <p class="vuoto">Non ci sono ancora foto della pietra.</p>
            <?php endif ?>
            <?php if ($punti): ?>
                <?= $this->insert('mappa', ['punti' => $punti]) ?>
            <?php endif ?>
        </section>

        <?php if ($persona['foto']): ?>
            <section>
                <h2>Fotografie</h2>
                <?= $this->insert('galleria', ['immagini' => $persona['foto'], 'alt' => 'Foto di ' . $titolo]) ?>
            </section>
        <?php endif ?>

        <?php if ($persona['url_fonte']): ?>
            <p>Fonte: <a href="<?= $this->e($persona['url_fonte']) ?>" target="_blank" rel="noopener">scheda completa</a></p>
        <?php endif ?>
    </article>
</div>

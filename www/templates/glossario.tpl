<?php $this->layout('layout', ['titolo' => $titolo]); ?>
    <?php if (!$termini): ?>
        <p>Non ci sono ancora termini.</p>
    <?php else: ?>
        <dl>
            <?php foreach ($termini as $voce): ?>
                <dt><strong><?= $this->e($voce['termine']) ?></strong></dt>
                <dd><?= nl2br($this->e($voce['definizione'])) ?></dd>
            <?php endforeach ?>
        </dl>
    <?php endif ?>

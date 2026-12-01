<?php $this->layout('layout', ['title' => 'Glossario']) ?>

<h1>Glossario</h1>
<?php if (!$termini): ?>
    <p>Non ci sono ancora termini.</p>
<?php else: ?>
    <dl class="glossario">
        <?php foreach ($termini as $voce): ?>
            <dt><?= $this->e($voce['termine']) ?></dt>
            <dd><?= nl2br($this->e($voce['definizione'])) ?></dd>
        <?php endforeach ?>
    </dl>
<?php endif ?>

<?php // Riceve $immagini (file in img/ e didascalia) e $alt ?>
<div class="galleria">
    <?php foreach ($immagini as $f): ?>
        <figure>
            <a href="img/<?= rawurlencode($f['file']) ?>">
                <img src="img/<?= rawurlencode($f['file']) ?>" loading="lazy"
                     alt="<?= $this->e(($f['didascalia'] ?? '') ?: $alt) ?>">
            </a>
            <?php if (!empty($f['didascalia'])): ?>
                <figcaption><?= $this->e($f['didascalia']) ?></figcaption>
            <?php endif ?>
        </figure>
    <?php endforeach ?>
</div>

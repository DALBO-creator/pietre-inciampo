<?php $this->layout('layout', ['title' => 'Termine del glossario']) ?>

<h1>Termine del glossario</h1>
<?php foreach ($errori as $errore): ?>
    <p class="errore"><?= $this->e($errore) ?></p>
<?php endforeach ?>

<form class="modulo" method="post" action="<?= $this->url($azione) ?>">
    <?= \Util\Csrf::campo() ?>
    <label for="termine">Termine</label>
    <input id="termine" name="termine" maxlength="100" value="<?= $this->e($voce['termine']) ?>" required>
    <label for="definizione">Definizione</label>
    <textarea id="definizione" name="definizione" rows="8" required><?= $this->e($voce['definizione']) ?></textarea>
    <button type="submit">Salva</button>
</form>
<p><a href="<?= $this->url('/admin/glossario') ?>">Annulla</a></p>

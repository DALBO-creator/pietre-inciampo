<?php $this->layout('layout', ['title' => 'Accesso']) ?>

<h1>Area riservata</h1>
<?php if ($errore): ?>
    <p class="errore"><?= $this->e($errore) ?></p>
<?php endif ?>

<form class="modulo" method="post" action="<?= $this->url('/login') ?>">
    <?= \Util\Csrf::campo() ?>
    <label for="username">Nome utente</label>
    <input id="username" name="username" value="<?= $this->e($username) ?>" autocomplete="username" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button type="submit">Entra</button>
</form>

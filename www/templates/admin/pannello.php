<?php $this->layout('layout', ['title' => 'Pannello']) ?>

<h1>Pannello di amministrazione</h1>
<ul>
    <li><a href="<?= $this->url('/admin/persone') ?>">Gestione persone</a></li>
    <li><a href="<?= $this->url('/admin/glossario') ?>">Gestione glossario</a></li>
</ul>

<form method="post" action="<?= $this->url('/logout') ?>">
    <?= \Util\Csrf::campo() ?>
    <button type="submit">Esci</button>
</form>

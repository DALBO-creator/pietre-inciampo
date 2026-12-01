<?php $this->layout('layout', ['title' => 'Gestione glossario']) ?>

<h1>Gestione glossario</h1>
<p>
    <a href="<?= $this->url('/admin') ?>">Pannello</a> ·
    <a href="<?= $this->url('/admin/glossario/nuovo') ?>">Nuovo termine</a>
</p>

<table>
    <tr><th>Termine</th><th>Azioni</th></tr>
    <?php foreach ($termini as $voce): ?>
        <tr>
            <td><?= $this->e($voce['termine']) ?></td>
            <td>
                <div class="azioni">
                    <a href="<?= $this->url('/admin/glossario/' . (int) $voce['id'] . '/modifica') ?>">Modifica</a>
                    <form method="post" action="<?= $this->url('/admin/glossario/' . (int) $voce['id'] . '/elimina') ?>"
                          onsubmit="return confirm('Eliminare questo termine?')">
                        <?= \Util\Csrf::campo() ?>
                        <button type="submit">Elimina</button>
                    </form>
                </div>
            </td>
        </tr>
    <?php endforeach ?>
</table>

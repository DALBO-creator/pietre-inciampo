<?php
use Util\Csrf;

$this->layout('layout', ['title' => 'Gestione persone']);
?>

<h1>Gestione persone</h1>

<p><a href="<?= $this->url('/admin/persone/nuova') ?>">+ Nuova persona</a></p>

<?php if (!$persone): ?>
    <p>Nessuna persona inserita.</p>
<?php else: ?>
    <table>
        <thead>
        <tr><th>Cognome e nome</th><th>Comune</th><th>Mappa</th><th>Azioni</th></tr>
        </thead>
        <tbody>
        <?php foreach ($persone as $p): ?>
            <tr>
                <td><a href="<?= $this->url('/persone/' . $p['id']) ?>"><?= $this->e($p['cognome'] . ' ' . $p['nome']) ?></a></td>
                <td><?= $this->e($p['comune'] ?? '') ?></td>
                <td><?= $p['lat'] !== null ? 'sì' : 'no' ?></td>
                <td class="azioni">
                    <a href="<?= $this->url('/admin/persone/' . $p['id'] . '/modifica') ?>">Modifica</a>
                    <form method="post" action="<?= $this->url('/admin/persone/' . $p['id'] . '/elimina') ?>"
                          onsubmit="return confirm('Eliminare questa persona?')">
                        <?= Csrf::campo() ?>
                        <button type="submit">Elimina</button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
<?php endif ?>

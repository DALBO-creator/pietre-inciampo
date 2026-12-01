<?php
use Util\Csrf;

$titolo = $id === null ? 'Nuova persona' : 'Modifica persona';
$this->layout('layout', ['title' => $titolo]);

$azione = $id === null ? '/admin/persone/nuova' : '/admin/persone/' . $id . '/modifica';
$v = fn(string $campo) => $this->e((string) ($valori[$campo] ?? ''));
?>

<p><a href="<?= $this->url('/admin/persone') ?>">&larr; Torna alla gestione</a></p>

<h1><?= $this->e($titolo) ?></h1>

<?php if ($errori): ?>
    <ul class="errori">
        <?php foreach ($errori as $errore): ?>
            <li><?= $this->e($errore) ?></li>
        <?php endforeach ?>
    </ul>
<?php endif ?>

<form class="modulo" method="post" action="<?= $this->url($azione) ?>">
    <?= Csrf::campo() ?>

    <label>Cognome *<input name="cognome" value="<?= $v('cognome') ?>" required maxlength="80"></label>
    <label>Nome *<input name="nome" value="<?= $v('nome') ?>" required maxlength="80"></label>
    <label>Sesso
        <select name="sesso">
            <option value="">-</option>
            <?php foreach (['M' => 'Maschio', 'F' => 'Femmina'] as $codice => $etichetta): ?>
                <option value="<?= $codice ?>" <?= ($valori['sesso'] ?? '') === $codice ? 'selected' : '' ?>><?= $etichetta ?></option>
            <?php endforeach ?>
        </select>
    </label>

    <label>Luogo di nascita<input name="luogo_nascita" value="<?= $v('luogo_nascita') ?>" maxlength="100"></label>
    <label>Data di nascita<input type="date" name="data_nascita" value="<?= $v('data_nascita') ?>"></label>
    <label>Luogo di morte<input name="luogo_morte" value="<?= $v('luogo_morte') ?>" maxlength="100"></label>
    <label>Data di morte<input type="date" name="data_morte" value="<?= $v('data_morte') ?>"></label>

    <label>Biografia<textarea name="biografia" rows="8"><?= $v('biografia') ?></textarea></label>

    <label>Indirizzo della pietra<input name="indirizzo_pietra" value="<?= $v('indirizzo_pietra') ?>" maxlength="150"></label>
    <label>Comune<input name="comune" value="<?= $v('comune') ?>" maxlength="80"></label>
    <label>Latitudine<input name="lat" value="<?= $v('lat') ?>" inputmode="decimal" placeholder="45.541600"></label>
    <label>Longitudine<input name="lng" value="<?= $v('lng') ?>" inputmode="decimal" placeholder="10.211800"></label>

    <label>Link alla fonte<input type="url" name="url_fonte" value="<?= $v('url_fonte') ?>" maxlength="255"></label>

    <button type="submit">Salva</button>
</form>

<?php
// Riceve $p (una persona); disegna la sua pietra d'inciampo
$donna = $p['sesso'] === 'F';
$fine = $donna ? 'a' : 'o';
$anno = fn(?string $d) => $d ? substr($d, 0, 4) : null;

$righe = [];
if ($p['data_nascita']) {
    $righe[] = "nat$fine " . $anno($p['data_nascita']);
}
if ($p['data_arresto']) {
    $righe[] = "arrestat$fine " . $anno($p['data_arresto']);
}
if ($p['data_liberazione']) {
    $righe[] = "liberat$fine " . $anno($p['data_liberazione']);
}
if ($p['data_morte']) {
    $righe[] = trim("mort$fine " . $anno($p['data_morte']));
    if ($p['luogo_morte']) {
        $righe[] = $p['luogo_morte'];
    }
}
?>
<span class="pietra">
    <span class="pietra-qui">qui abitava</span>
    <span class="pietra-nome"><?= $this->e($p['nome']) ?><br><?= $this->e($p['cognome']) ?></span>
    <?php foreach ($righe as $riga): ?>
        <span><?= $this->e($riga) ?></span>
    <?php endforeach ?>
</span>

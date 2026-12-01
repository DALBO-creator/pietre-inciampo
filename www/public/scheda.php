<?php

require '../vendor/autoload.php';

use League\Plates\Engine;
use Model\PersonaRepository;

$template = new Engine('../templates', 'tpl');

$id = (int) ($_GET['id'] ?? 0);
$persona = PersonaRepository::getPersonaByID($id);
if ($persona === null) {
    http_response_code(404);
    echo $template->render('404', ['titolo' => 'Persona non trovata']);
    exit;
}

echo $template->render('scheda', [
    'titolo' => $persona['nome'] . ' ' . $persona['cognome'],
    'persona' => $persona,
    'punti' => PersonaRepository::getPunti([$id => $persona]),
]);

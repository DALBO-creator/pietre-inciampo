<?php

require '../vendor/autoload.php';

use League\Plates\Engine;
use Model\PersonaRepository;

$template = new Engine('../templates', 'tpl');

$q = trim((string) ($_GET['q'] ?? ''));

echo $template->render('persone', [
    'titolo' => 'Persone',
    'persone' => PersonaRepository::getPersone($q),
    'q' => $q,
]);

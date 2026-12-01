<?php

require '../vendor/autoload.php';

use League\Plates\Engine;
use Model\PersonaRepository;

$template = new Engine('../templates', 'tpl');

$persone = PersonaRepository::getPersone();

echo $template->render('home', [
    'titolo' => "Pietre d'inciampo a Brescia",
    'persone' => $persone,
    'punti' => PersonaRepository::getPunti($persone),
]);
